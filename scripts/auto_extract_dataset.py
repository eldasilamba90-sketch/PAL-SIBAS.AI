import io
import json
import os
import sys
import time
from pathlib import Path

# Add project root to path
PROJECT_ROOT = Path(__file__).resolve().parent.parent
sys.path.insert(0, str(PROJECT_ROOT))

from scripts.extract_housing_features import analyze_single_image

def auto_extract_all():
    base_dir = PROJECT_ROOT / "storage" / "app" / "labeled_dataset"
    images_dir = base_dir / "images"
    json_path = base_dir / "annotations.json"

    if not images_dir.exists():
        print(json.dumps({"success": False, "message": "Direktori images tidak ditemukan."}))
        return

    # Load existing annotations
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
        "desil_1": 0,
        "desil_2": 0,
        "desil_3": 0,
        "desil_4": 0,
        "bukan_rumah": 0,
        "unlabeled": 0
    }

    t0 = time.time()
    for idx, filename in enumerate(image_files):
        img_path = str(images_dir / filename)
        try:
            res = analyze_single_image(img_path)
            if not res or not res.get("is_house", True):
                label = "bukan_rumah"
                reason = res.get("validation_message", "Non-rumah / objek di luar fisik hunian") if res else "Gagal verifikasi"
            else:
                score = res.get("damage_score", 0)
                if score >= 25:
                    label = "desil_1"
                elif score >= 15:
                    label = "desil_2"
                elif score >= 10:
                    label = "desil_3"
                else:
                    label = "desil_4"
                reason = res.get("reason", "")

            annotations[filename] = {
                "filename": filename,
                "label": label,
                "damage_score": res.get("damage_score", 0) if res and res.get("is_house") else None,
                "source": "ai_vision_extractor",
                "ai_reason": reason,
                "updated_at": time.strftime("%Y-%m-%d %H:%M:%S")
            }

            stats[label] = stats.get(label, 0) + 1
            stats["processed"] += 1
        except Exception as e:
            # Fallback preserve label if error
            current_lbl = annotations.get(filename, {}).get("label", "unlabeled")
            stats[current_lbl] = stats.get(current_lbl, 0) + 1

    # Save back annotations.json
    with open(json_path, "w", encoding="utf-8") as f:
        json.dump(annotations, f, indent=2, ensure_ascii=False)

    duration = round(time.time() - t0, 2)
    stats["duration_seconds"] = duration
    stats["success"] = True
    stats["message"] = f"Berhasil mengekstraksi dan memperbarui {stats['processed']} foto berdasarkan kondisi fisik visual ({duration} detik)."

    print(json.dumps(stats, ensure_ascii=False))

if __name__ == "__main__":
    auto_extract_all()
