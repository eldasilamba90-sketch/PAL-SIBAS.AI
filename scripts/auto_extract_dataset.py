import json
import os
import sys
import time
from pathlib import Path

for _env_k in ("OPENBLAS_NUM_THREADS", "OMP_NUM_THREADS", "MKL_NUM_THREADS", "NUMEXPR_NUM_THREADS", "VECLIB_MAXIMUM_THREADS"):
    os.environ.setdefault(_env_k, "1")

# Add project root & scripts to path
PROJECT_ROOT = Path(__file__).resolve().parent.parent
sys.path.insert(0, str(PROJECT_ROOT))
sys.path.insert(0, str(PROJECT_ROOT / "scripts"))

from auto_label_batch import classify_single_for_labeling  # noqa: E402


def auto_extract_all():
    base_dir = PROJECT_ROOT / "storage" / "app" / "labeled_dataset"
    images_dir = base_dir / "images"
    json_path = base_dir / "annotations.json"

    if not images_dir.exists():
        print(json.dumps({"success": False, "message": "Direktori images tidak ditemukan."}))
        return

    annotations = {}
    if json_path.exists():
        try:
            with open(json_path, "r", encoding="utf-8") as f:
                annotations = json.load(f)
        except Exception:
            annotations = {}

    image_files = [
        f for f in os.listdir(images_dir)
        if f.lower().endswith(('.jpg', '.jpeg', '.png', '.webp', '.bmp'))
    ]

    total = len(image_files)
    if total == 0:
        print(json.dumps({"success": True, "count": 0, "message": "Tidak ada foto di dataset untuk diekstraksi."}))
        return

    stats = {
        "total": total,
        "processed": 0,
        "roboflow_used": 0,
        "desil_1": 0,
        "desil_2": 0,
        "desil_3": 0,
        "desil_4": 0,
        "bukan_rumah": 0,
        "unlabeled": 0,
    }

    t0 = time.time()
    for filename in image_files:
        img_path = images_dir / filename
        try:
            res = classify_single_for_labeling(img_path)
            label = res.get("label", "desil_3")
            conf = float(res.get("confidence", 0.0))
            needs_review = bool(res.get("needs_review", conf < 80.0))
            rf_info = res.get("roboflow") or {}
            if rf_info.get("used"):
                stats["roboflow_used"] += 1

            annotations[filename] = {
                **(annotations.get(filename) or {}),
                "filename": filename,
                "label": label,
                "confidence": conf,
                "needs_review": needs_review,
                "status": "needs_review" if needs_review else "auto_labeled",
                "source": "roboflow_rfdetr_auto" if rf_info.get("used") else "ai_vision_extractor",
                "ai_reason": res.get("reason", ""),
                "roboflow": rf_info,
                "updated_at": time.strftime("%Y-%m-%d %H:%M:%S"),
            }

            stats[label] = stats.get(label, 0) + 1
            stats["processed"] += 1
        except Exception:
            current_lbl = annotations.get(filename, {}).get("label", "unlabeled")
            stats[current_lbl] = stats.get(current_lbl, 0) + 1

    with open(json_path, "w", encoding="utf-8") as f:
        json.dump(annotations, f, indent=2, ensure_ascii=False)

    duration = round(time.time() - t0, 2)
    stats["duration_seconds"] = duration
    stats["success"] = True
    stats["message"] = (
        f"Berhasil auto-label {stats['processed']} foto via Roboflow API & Vision Engine "
        f"({stats['roboflow_used']} diproses Roboflow rfdetr-base, {duration} detik)."
    )

    print(json.dumps(stats, ensure_ascii=False))


if __name__ == "__main__":
    auto_extract_all()
