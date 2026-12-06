import argparse
import json
import os
import sys
from pathlib import Path

for _env_k in ("OPENBLAS_NUM_THREADS", "OMP_NUM_THREADS", "MKL_NUM_THREADS", "NUMEXPR_NUM_THREADS", "VECLIB_MAXIMUM_THREADS"):
    os.environ.setdefault(_env_k, "1")

BASE_DIR = Path(__file__).resolve().parent.parent
sys.path.insert(0, str(BASE_DIR / "scripts"))

import extract_housing_features as ehf  # noqa: E402

FIVE_CLASSES = {"desil_1", "desil_2", "desil_3", "desil_4", "bukan_rumah"}

LEGACY_TO_DESIL = {
    "rusak_berat": "desil_1",
    "rusak_sedang": "desil_2",
    "rusak_ringan": "desil_3",
    "kokoh_permanen": "desil_4",
    "bukan_rumah": "bukan_rumah",
    "desil_1": "desil_1",
    "desil_2": "desil_2",
    "desil_3": "desil_3",
    "desil_4": "desil_4",
}

ROBOFLOW_NON_HOUSE_CLASSES = {
    "person", "bicycle", "car", "motorcycle", "airplane", "bus", "train", "truck",
    "boat", "cat", "dog", "horse", "sheep", "cow", "elephant", "bear", "zebra",
    "giraffe", "bird", "backpack", "umbrella", "handbag", "suitcase", "bottle",
    "cup", "laptop", "mouse", "remote", "keyboard", "cell phone", "book", "tv",
}

_ROBOFLOW_CLIENT = None
_ROBOFLOW_CLIENT_INIT = False


def _read_env_value(key: str, default: str = "") -> str:
    val = os.environ.get(key)
    if val:
        return val.strip().strip('"').strip("'")
    env_file = BASE_DIR / ".env"
    if env_file.exists():
        try:
            for line in env_file.read_text(encoding="utf-8", errors="ignore").splitlines():
                line = line.strip()
                if not line or line.startswith("#") or "=" not in line:
                    continue
                k, v = line.split("=", 1)
                if k.strip() == key:
                    return v.strip().strip('"').strip("'")
        except Exception:
            pass
    return default


def _get_roboflow_client():
    global _ROBOFLOW_CLIENT, _ROBOFLOW_CLIENT_INIT
    if _ROBOFLOW_CLIENT_INIT:
        return _ROBOFLOW_CLIENT
    _ROBOFLOW_CLIENT_INIT = True

    api_key = _read_env_value("ROBOFLOW_API_KEY", "")
    api_url = _read_env_value("ROBOFLOW_API_URL", "https://serverless.roboflow.com")
    if not api_key:
        return None

    try:
        from inference_sdk import InferenceHTTPClient  # type: ignore
        _ROBOFLOW_CLIENT = InferenceHTTPClient(api_url=api_url, api_key=api_key)
    except Exception:
        _ROBOFLOW_CLIENT = None
    return _ROBOFLOW_CLIENT


def infer_roboflow_rfdetr(image_path: Path) -> dict:
    """Jalankan inferensi objek via Roboflow Serverless API (rfdetr-base)."""
    client = _get_roboflow_client()
    model_id = _read_env_value("ROBOFLOW_MODEL_ID", "rfdetr-base")
    if client is None:
        return {"used": False, "model_id": model_id, "predictions": [], "non_house_hit": None}

    try:
        raw = client.infer(str(image_path), model_id=model_id)
        preds = raw.get("predictions", []) if isinstance(raw, dict) else []
        img_info = raw.get("image", {}) if isinstance(raw, dict) else {}
        img_w = float(img_info.get("width") or 1)
        img_h = float(img_info.get("height") or 1)
        img_area = max(1.0, img_w * img_h)

        top_classes = []
        non_house_hit = None
        non_house_total_area = 0.0
        max_non_house_conf = 0.0
        for p in preds:
            cls_name = str(p.get("class") or "").lower().strip()
            conf = float(p.get("confidence") or 0.0)
            cx = float(p.get("x") or 0.0)
            cy = float(p.get("y") or 0.0)
            w = float(p.get("width") or 0.0)
            h = float(p.get("height") or 0.0)
            area_ratio = (w * h) / img_area if img_area > 0 else 0.0
            left_pct = max(0.0, min(100.0, ((cx - w / 2.0) / img_w) * 100.0))
            top_pct = max(0.0, min(100.0, ((cy - h / 2.0) / img_h) * 100.0))
            width_pct = max(0.0, min(100.0 - left_pct, (w / img_w) * 100.0))
            height_pct = max(0.0, min(100.0 - top_pct, (h / img_h) * 100.0))
            if cls_name:
                top_classes.append({
                    "class": cls_name,
                    "confidence": round(conf, 4),
                    "area_ratio": round(area_ratio, 4),
                    "left_pct": round(left_pct, 2),
                    "top_pct": round(top_pct, 2),
                    "width_pct": round(width_pct, 2),
                    "height_pct": round(height_pct, 2),
                })
            if cls_name in ROBOFLOW_NON_HOUSE_CLASSES and conf >= 0.65:
                non_house_total_area += area_ratio
                max_non_house_conf = max(max_non_house_conf, conf)
                if conf >= 0.72 and area_ratio >= 0.28:
                    if non_house_hit is None or conf > non_house_hit["confidence"]:
                        non_house_hit = {"class": cls_name, "confidence": conf, "area_ratio": area_ratio}

        if non_house_hit is None and non_house_total_area >= 0.45 and max_non_house_conf >= 0.75:
            non_house_hit = {"class": "non_house_objects", "confidence": max_non_house_conf, "area_ratio": round(non_house_total_area, 4)}

        return {
            "used": True,
            "model_id": model_id,
            "image_width": int(img_w),
            "image_height": int(img_h),
            "predictions": top_classes[:8],
            "non_house_hit": non_house_hit,
        }
    except Exception as exc:
        return {"used": False, "model_id": model_id, "error": str(exc), "predictions": [], "non_house_hit": None}


def classify_single_for_labeling(image_path: Path) -> dict:
    """Klasifikasikan satu foto ke salah satu dari 5 kelas (desil_1..desil_4, bukan_rumah) + confidence 0-100."""
    rf_info = infer_roboflow_rfdetr(image_path)
    res = ehf.analyze_single_image(str(image_path), vision_mode="auto")

    if not res.get("is_house", False):
        world = res.get("yolo_world") or {}
        non_house_conf = float(world.get("max_non_house_conf", 0.90))
        conf_pct = round(min(99.5, max(80.0, non_house_conf * 100.0)), 2)
        return {
            "path": str(image_path),
            "label": "bukan_rumah",
            "confidence": conf_pct,
            "needs_review": conf_pct < 80.0,
            "status": "needs_review" if conf_pct < 80.0 else "auto_labeled",
            "reason": res.get("validation_message", "Terdeteksi objek non-rumah."),
            "roboflow": rf_info,
        }

    # Jika Roboflow rfdetr-base mendeteksi objek non-rumah dominan (dan belum ada custom best.pt), langsung tandai bukan_rumah
    rf_hit = rf_info.get("non_house_hit")
    yolo_probs = res.get("yolo_probs") or {}
    raw_conf = float(res.get("confidence") or 0.75)
    if rf_hit and not yolo_probs:
        conf_pct = round(min(99.5, max(80.0, rf_hit["confidence"] * 100.0)), 2)
        return {
            "path": str(image_path),
            "label": "bukan_rumah",
            "confidence": conf_pct,
            "needs_review": conf_pct < 80.0,
            "status": "needs_review" if conf_pct < 80.0 else "auto_labeled",
            "reason": f"Roboflow ({rf_info['model_id']}) mendeteksi objek non-rumah dominan: {rf_hit['class']} ({conf_pct}%).",
            "roboflow": rf_info,
        }

    pred_desil = res.get("predicted_desil") or "desil_3"
    label = LEGACY_TO_DESIL.get(pred_desil, "desil_3")

    if yolo_probs:
        best_prob = max([float(v) for v in yolo_probs.values()], default=raw_conf)
        raw_conf = max(raw_conf, best_prob) if label in yolo_probs else raw_conf

    conf_pct = round(min(99.9, max(0.0, raw_conf * 100.0)), 2)
    needs_review = conf_pct < 80.0

    reason = res.get("reason", "")
    if rf_info.get("used"):
        det_names = ", ".join([f"{d['class']}({int(d['confidence']*100)}%)" for d in rf_info.get("predictions", [])[:3]])
        if det_names:
            reason = f"{reason} | Roboflow {rf_info['model_id']}: {det_names}".strip(" |")

    return {
        "path": str(image_path),
        "label": label if label in FIVE_CLASSES else "desil_3",
        "confidence": conf_pct,
        "needs_review": needs_review,
        "status": "needs_review" if needs_review else "auto_labeled",
        "reason": reason,
        "roboflow": rf_info,
    }


def main():
    parser = argparse.ArgumentParser(description="Auto-labeling batch 5 kelas PAL-SIBAS.AI + Roboflow API")
    parser.add_argument("--file-list", required=True, help="Path ke JSON array berisi path foto")
    args = parser.parse_args()

    list_path = Path(args.file_list)
    if not list_path.exists():
        print(json.dumps({"success": False, "error": "File list tidak ditemukan."}))
        sys.exit(1)

    with open(list_path, "r", encoding="utf-8") as f:
        paths = json.load(f)

    results = []
    for p_str in paths:
        p = Path(p_str)
        if not p.exists():
            continue
        try:
            results.append(classify_single_for_labeling(p))
        except Exception as exc:
            results.append({
                "path": str(p),
                "label": "desil_3",
                "confidence": 0.0,
                "needs_review": True,
                "status": "needs_review",
                "reason": f"Gagal auto-label: {exc}",
            })

    print(json.dumps({"success": True, "count": len(results), "results": results}, ensure_ascii=False))


if __name__ == "__main__":
    main()
