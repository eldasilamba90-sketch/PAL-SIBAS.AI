import argparse
import json
import sys
from pathlib import Path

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


def classify_single_for_labeling(image_path: Path) -> dict:
    """Klasifikasikan satu foto ke salah satu dari 5 kelas (desil_1..desil_4, bukan_rumah) + confidence 0-100."""
    res = ehf.analyze_single_image(str(image_path), vision_mode="auto")

    if not res.get("is_house", False):
        # Cek confidence non-rumah dari YOLO-World atau fallback 90%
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
        }

    # Jika best.pt tersedia, cek probabilitas langsung 5 kelas / legacy 4 kelas
    yolo_probs = res.get("yolo_probs") or {}
    pred_desil = res.get("predicted_desil") or "desil_3"
    label = LEGACY_TO_DESIL.get(pred_desil, "desil_3")

    raw_conf = float(res.get("confidence") or 0.75)
    if yolo_probs:
        # Ambil confidence tertinggi yang selaras dengan label terpilih
        best_prob = max([float(v) for v in yolo_probs.values()], default=raw_conf)
        raw_conf = max(raw_conf, best_prob) if label in yolo_probs else raw_conf

    conf_pct = round(min(99.9, max(0.0, raw_conf * 100.0)), 2)
    needs_review = conf_pct < 80.0

    return {
        "path": str(image_path),
        "label": label if label in FIVE_CLASSES else "desil_3",
        "confidence": conf_pct,
        "needs_review": needs_review,
        "status": "needs_review" if needs_review else "auto_labeled",
        "reason": res.get("reason", ""),
    }


def main():
    parser = argparse.ArgumentParser(description="Auto-labeling batch 5 kelas PAL-SIBAS.AI")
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
