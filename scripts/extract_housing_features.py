import sys
import json
import os
import io
import contextlib
import warnings
import argparse
from pathlib import Path

for _env_k in ("OPENBLAS_NUM_THREADS", "OMP_NUM_THREADS", "MKL_NUM_THREADS", "NUMEXPR_NUM_THREADS", "VECLIB_MAXIMUM_THREADS"):
    os.environ.setdefault(_env_k, "1")
os.environ.setdefault("YOLO_VERBOSE", "False")

import numpy as np

warnings.filterwarnings("ignore")

# Ensure stdout uses utf-8
if sys.platform == "win32":
    sys.stdout = io.TextIOWrapper(sys.stdout.buffer, encoding='utf-8')

try:
    import cv2
except ImportError as e:
    print(json.dumps({
        "success": False,
        "is_house": False,
        "error": f"Modul OpenCV belum lengkap: {str(e)}"
    }, ensure_ascii=False))
    sys.exit(1)


def compute_shannon_entropy(gray_img):
    """Hitung entropi Shannon 8-bit citra grayscale menggunakan histogram OpenCV/NumPy."""
    hist = cv2.calcHist([gray_img], [0], None, [256], [0, 256]).ravel()
    total = float(hist.sum())
    if total <= 0:
        return 0.0
    probs = hist[hist > 0] / total
    return float(-np.sum(probs * np.log2(probs)))


def compute_glcm_contrast_homogeneity(gray_q):
    """Hitung GLCM contrast & homogeneity rata-rata (jarak 1 & 3, sudut 0 & 90 derajat) secara vektorisasi NumPy."""
    q = gray_q.astype(np.float32)
    contrasts = []
    homogeneities = []
    for d in (1, 3):
        if q.shape[1] > d:
            diff_h = q[:, :-d] - q[:, d:]
            d2 = diff_h * diff_h
            contrasts.append(float(np.mean(d2)))
            homogeneities.append(float(np.mean(1.0 / (1.0 + d2))))
        if q.shape[0] > d:
            diff_v = q[:-d, :] - q[d:, :]
            d2 = diff_v * diff_v
            contrasts.append(float(np.mean(d2)))
            homogeneities.append(float(np.mean(1.0 / (1.0 + d2))))
    if not contrasts:
        return 0.0, 1.0
    return float(np.mean(contrasts)), float(np.mean(homogeneities))

BASE_DIR = Path(__file__).resolve().parent.parent
MODELS_DIR = BASE_DIR / "storage" / "app" / "models"
YOLO_WEIGHT_CANDIDATES = [
    MODELS_DIR / "yolo11n_palanro_best.pt",
    MODELS_DIR / "best.pt",
]
YOLO_WORLD_WEIGHTS = MODELS_DIR / "yolov8s-worldv2.pt"

WORLD_WOODEN_HOUSE_CLASSES = [
    "wooden house",
    "wooden stilt house",
    "stilt house",
    "wooden shack",
    "damaged wooden house",
    "bamboo hut",
    "weathered timber wall",
    "wooden plank wall",
    "shack",
    "hovel",
    "hut"
]
WORLD_CONCRETE_SPECIFIC_CLASSES = [
    "concrete house",
    "brick house",
    "modern house",
    "luxury house",
    "modern concrete building",
    "plastered brick house",
    "stone house"
]
WORLD_GENERIC_HOUSE_CLASSES = [
    "house",
    "building",
    "residential building",
    "residential house building",
    "facade of house",
    "exterior wall of house",
    "wall of house"
]
WORLD_CONCRETE_HOUSE_CLASSES = WORLD_CONCRETE_SPECIFIC_CLASSES + WORLD_GENERIC_HOUSE_CLASSES
WORLD_HOUSE_CLASSES = WORLD_WOODEN_HOUSE_CLASSES + WORLD_CONCRETE_HOUSE_CLASSES
WORLD_NON_HOUSE_CLASSES = [
    # Manusia & Wajah
    "person",
    "human figure",
    "woman",
    "man",
    "human face",
    "portrait",
    "selfie",
    "group of people",
    "child",
    "crowd",
    # Makhluk Fiksi, Hantu & Supernatural
    "ghost",
    "phantom",
    "spooky figure",
    "creature",
    "monster",
    "fictional character",
    # Hewan
    "animal",
    "dog",
    "cat",
    "cow",
    "horse",
    "goat",
    "bird",
    "chicken",
    "sheep",
    # Kendaraan & Jalur Rel
    "car",
    "motorcycle",
    "bicycle",
    "truck",
    "bus",
    "scooter",
    "vehicle",
    "wheel",
    "railroad",
    "railway",
    "railroad tracks",
    "railway tracks",
    "train tracks",
    # Dokumen, Surat, Seni & Grafis Digital
    "document",
    "receipt",
    "screenshot",
    "logo",
    "diagram",
    "graphic",
    "text paper",
    "id card",
    "paper",
    "certificate",
    "artwork",
    "painting",
    "drawing",
    "illustration",
    # Ruang Dalam & Perabot Interior
    "room interior",
    "indoor room",
    "furniture",
    "sofa",
    "bed",
    "indoor furniture",
    "kitchen",
    "wardrobe",
    "table",
    "dining table",
    # Elektronik & Konsumsi
    "food",
    "plate of food",
    "laptop",
    "cell phone",
    "television",
    "computer monitor",
    # Lanskap Murni & Pemandangan Gelap/Berkabut
    "tree",
    "forest",
    "open landscape",
    "empty road",
    "river",
    "mountain",
    "sky",
    "flower",
    "dark forest",
    "foggy landscape",
    "foggy forest",
    "misty landscape",
    "night scene",
    "spooky scene",
]

_YOLO_MODEL = None
_YOLO_WEIGHTS_USED = None
_YOLO_WORLD_MODEL = None


def get_yolo_cls_model():
    """Muat model YOLO11n-cls terlatih (best.pt) sekali per proses jika tersedia."""
    global _YOLO_MODEL, _YOLO_WEIGHTS_USED
    if _YOLO_MODEL is not None:
        return _YOLO_MODEL, _YOLO_WEIGHTS_USED

    weights_path = next((p for p in YOLO_WEIGHT_CANDIDATES if p.exists()), None)
    if weights_path is None:
        return None, None

    try:
        buf = io.StringIO()
        with contextlib.redirect_stdout(buf):
            from ultralytics import YOLO
            _YOLO_MODEL = YOLO(str(weights_path))
            _YOLO_WEIGHTS_USED = weights_path.name
    except Exception:
        _YOLO_MODEL = None
        _YOLO_WEIGHTS_USED = None
    return _YOLO_MODEL, _YOLO_WEIGHTS_USED


def get_yolo_world_model():
    """Muat model YOLOv8s-worldv2 open-vocabulary sebagai Model 1 cadangan ketika best.pt belum dilatih."""
    global _YOLO_WORLD_MODEL
    if _YOLO_WORLD_MODEL is not None:
        return _YOLO_WORLD_MODEL

    src = str(YOLO_WORLD_WEIGHTS if YOLO_WORLD_WEIGHTS.exists() else "yolov8s-worldv2.pt")
    try:
        buf = io.StringIO()
        with contextlib.redirect_stdout(buf):
            from ultralytics import YOLOWorld
            model = YOLOWorld(src)
            model.set_classes(WORLD_HOUSE_CLASSES + WORLD_NON_HOUSE_CLASSES)
            _YOLO_WORLD_MODEL = model
    except Exception:
        _YOLO_WORLD_MODEL = None
    return _YOLO_WORLD_MODEL


def predict_yolo_cls(image_path):
    """Inferensi YOLO11n-cls pada satu citra menggunakan best.pt."""
    model, weights_name = get_yolo_cls_model()
    if model is None:
        return None

    try:
        buf = io.StringIO()
        with contextlib.redirect_stdout(buf):
            preds = model.predict(str(image_path), imgsz=160, device="cpu", verbose=False)
        if not preds:
            return None
        r = preds[0]
        probs_tensor = r.probs.data.cpu().numpy().tolist()
        probs_map = {str(r.names[i]): round(float(p), 4) for i, p in enumerate(probs_tensor)}
        top1_idx = int(r.probs.top1)
        top1_cls = str(r.names[top1_idx])
        top1_conf = float(r.probs.top1conf)
        return {
            "weights": weights_name,
            "top_class": top1_cls,
            "confidence": round(top1_conf, 4),
            "probs": probs_map,
        }
    except Exception:
        return None


def predict_yolo_world(image_path):
    """Inferensi zero-shot YOLOv8s-worldv2 untuk deteksi rumah vs non-rumah."""
    model = get_yolo_world_model()
    if model is None:
        return None

    try:
        buf = io.StringIO()
        with contextlib.redirect_stdout(buf):
            preds = model.predict(str(image_path), imgsz=640, conf=0.08, device="cpu", verbose=False)
        if not preds:
            return None
        r = preds[0]
        img_area = float(r.orig_shape[0] * r.orig_shape[1]) if r.orig_shape else 1.0

        detections = []
        house_detections = []
        non_house_detections = []

        if r.boxes is not None and len(r.boxes) > 0:
            for box in r.boxes:
                cls_id = int(box.cls[0])
                lbl = str(r.names[cls_id])
                cf = float(box.conf[0])
                xyxy = [float(x) for x in box.xyxy[0]]
                box_area = (xyxy[2] - xyxy[0]) * (xyxy[3] - xyxy[1])
                area_ratio = float(box_area / img_area)

                det_item = {"label": lbl, "conf": round(cf, 4), "area_ratio": round(area_ratio, 4)}
                detections.append(det_item)

                if lbl in WORLD_HOUSE_CLASSES:
                    house_detections.append(det_item)
                else:
                    non_house_detections.append(det_item)

        max_house_conf = max([d["conf"] for d in house_detections], default=0.0)
        max_house_area = max([d["area_ratio"] for d in house_detections], default=0.0)
        total_house_area = min(1.0, sum(d["area_ratio"] for d in house_detections))
        effective_house_area = max(max_house_area, total_house_area * 0.7)
        best_house_label = next((d["label"] for d in house_detections if d["conf"] == max_house_conf), None)

        max_non_house_conf = max([d["conf"] for d in non_house_detections], default=0.0)
        best_non_house_det = max(non_house_detections, key=lambda d: d["conf"], default=None)
        best_non_house_label = best_non_house_det["label"] if best_non_house_det else None
        best_non_house_area = best_non_house_det["area_ratio"] if best_non_house_det else 0.0

        PERSON_LABELS = {
            "person", "human figure", "woman", "man", "human face", "portrait", "selfie",
            "group of people", "child", "crowd", "ghost", "phantom", "spooky figure", "creature", "monster", "fictional character"
        }
        ANIMAL_LABELS = {"animal", "dog", "cat", "cow", "horse", "goat", "bird", "chicken", "sheep"}
        VEHICLE_LABELS = {
            "car", "motorcycle", "bicycle", "truck", "bus", "scooter", "vehicle", "wheel",
            "railroad", "railway", "railroad tracks", "railway tracks", "train tracks"
        }
        DOC_GRAPHIC_LABELS = {
            "document", "receipt", "screenshot", "logo", "diagram", "graphic", "text paper",
            "id card", "paper", "certificate", "artwork", "painting", "drawing", "illustration"
        }
        INDOOR_LABELS = {
            "room interior", "indoor room", "furniture", "sofa", "bed", "indoor furniture",
            "kitchen", "wardrobe", "table", "dining table", "food", "plate of food", "laptop",
            "cell phone", "television", "computer monitor"
        }
        NATURE_LABELS = {
            "tree", "forest", "open landscape", "empty road", "river", "mountain", "sky", "flower",
            "dark forest", "foggy landscape", "foggy forest", "misty landscape", "night scene", "spooky scene"
        }

        # Hanya hitung area objek non-rumah jika confidence cukup meyakinkan (conf >= 0.18)
        significant_non_house = [d for d in non_house_detections if d["conf"] >= 0.18]
        max_non_house_area = max([d["area_ratio"] for d in significant_non_house], default=0.0)
        max_vehicle_area = max([d["area_ratio"] for d in significant_non_house if d["label"] in VEHICLE_LABELS], default=0.0)
        max_animal_area = max([d["area_ratio"] for d in significant_non_house if d["label"] in ANIMAL_LABELS], default=0.0)
        max_indoor_area = max([d["area_ratio"] for d in significant_non_house if d["label"] in INDOOR_LABELS], default=0.0)

        # Jika rumah terdeteksi cukup jelas dan lebih dominan daripada objek non-rumah, jangan mudah menolak
        strong_house_present = (
            len(house_detections) > 0
            and (
                (max_house_conf >= 0.25 and effective_house_area >= 0.20 and max_house_conf >= max_non_house_conf)
                or (max_house_conf >= 0.15 and effective_house_area >= 0.45)
            )
        )

        # Cek apakah terdeteksi non-rumah dominan:
        is_dominant_person = (
            any(
                d["label"] in ["human face", "portrait", "selfie", "ghost", "phantom", "spooky figure", "creature", "monster"]
                and d["conf"] >= 0.25
                for d in non_house_detections
            ) or (
                any(
                    d["label"] in ["person", "human figure", "woman", "man", "child"]
                    and ((d["conf"] >= 0.45 and d["area_ratio"] >= 0.45) or (d["conf"] >= 0.30 and d["area_ratio"] >= 0.35 and max_house_area < 0.30))
                    for d in non_house_detections
                )
            ) or (
                best_non_house_label in PERSON_LABELS
                and max_non_house_conf >= 0.50
                and best_non_house_area >= 0.40
                and effective_house_area < 0.20
            )
        ) and not strong_house_present

        is_dominant_animal = (
            best_non_house_label in ANIMAL_LABELS
            and max_non_house_conf >= 0.30
            and max_non_house_conf > (max_house_conf + 0.05)
            and (max_animal_area >= 0.20 or max_house_conf < 0.15)
        ) and not strong_house_present

        is_dominant_vehicle = (
            best_non_house_label in VEHICLE_LABELS
            and max_vehicle_area >= 0.25
            and (max_vehicle_area > effective_house_area or effective_house_area < 0.20)
        ) and not strong_house_present

        is_graphic_doc = (
            best_non_house_label in DOC_GRAPHIC_LABELS
            and (max_non_house_conf >= 0.22 or best_non_house_area >= 0.20)
            and effective_house_area < 0.25
        ) and not strong_house_present

        is_indoor_furniture = (
            best_non_house_label in INDOOR_LABELS
            and max_non_house_conf >= 0.24
            and (max_indoor_area >= 0.25 or max_house_conf < 0.15)
        ) and not strong_house_present

        is_pure_nature = (
            best_non_house_label in NATURE_LABELS
            and max_non_house_conf >= 0.25
            and effective_house_area < 0.15
            and max_house_conf < 0.18
        )

        is_house_detected = True
        reject_reason = None

        if is_dominant_person:
            is_house_detected = False
            reject_reason = f"Foto yang Anda unggah terdeteksi berfokus pada orang/karakter/sosok ({best_non_house_label}), bukan foto fisik bangunan rumah warga. Mohon unggah foto fisik bangunan rumah warga."
        elif is_dominant_animal:
            is_house_detected = False
            reject_reason = f"Foto yang Anda unggah terdeteksi berupa objek hewan ({best_non_house_label}), bukan foto fisik bangunan rumah warga. Mohon unggah foto fisik bangunan rumah warga."
        elif is_dominant_vehicle:
            is_house_detected = False
            reject_reason = f"Foto yang Anda unggah terdeteksi fokus pada kendaraan atau jalur rel ({best_non_house_label}), bukan fisik bangunan rumah warga. Mohon unggah foto fisik bangunan rumah."
        elif is_graphic_doc:
            is_house_detected = False
            reject_reason = "Foto yang Anda unggah terdeteksi berupa dokumen, kartu identitas, logo, karya seni, atau tangkapan layar grafik, bukan foto fisik rumah warga. Mohon unggah foto fisik bangunan rumah."
        elif is_indoor_furniture:
            is_house_detected = False
            reject_reason = f"Foto yang Anda unggah terdeteksi berupa ruangan dalam / perabot interior ({best_non_house_label}), bukan tampak luar bangunan rumah. Mohon unggah foto fisik tampak luar bangunan rumah warga."
        elif is_pure_nature:
            is_house_detected = False
            reject_reason = f"Foto yang Anda unggah berupa pemandangan alam/hutan/pepohonan ({best_non_house_label}) tanpa fisik bangunan rumah warga. Mohon pastikan foto menampilkan tampak fisik rumah secara jelas."
        elif len(house_detections) == 0:
            is_house_detected = False
            if best_non_house_label:
                reject_reason = f"Bangunan fisik rumah tidak terdeteksi pada citra foto (terdeteksi objek: {best_non_house_label}). Mohon unggah foto fisik bangunan rumah warga."
            else:
                reject_reason = "Objek fisik bangunan rumah warga tidak terdeteksi pada citra foto. Mohon unggah foto fisik tampak bangunan rumah warga dengan pencahayaan cukup."
        elif max_non_house_conf >= 0.28 and max_house_conf < 0.22 and effective_house_area < 0.35 and max_non_house_conf > (max_house_conf + 0.05):
            is_house_detected = False
            reject_reason = f"Objek utama pada foto terdeteksi sebagai {best_non_house_label} (bukan bangunan rumah warga). Mohon unggah foto fisik tampak luar bangunan rumah warga."
        elif max_house_area < 0.30 and max_non_house_conf > max_house_conf and max_non_house_area > max_house_area:
            is_house_detected = False
            reject_reason = f"Objek utama pada foto bukan bangunan rumah warga (terdeteksi dominan: {best_non_house_label}). Mohon unggah foto fisik tampak bangunan rumah warga secara jelas."
        elif max_house_conf < 0.14 and effective_house_area < 0.14 and max_non_house_conf >= 0.20:
            is_house_detected = False
            reject_reason = f"Objek utama pada foto bukan bangunan rumah warga (terdeteksi: {best_non_house_label}). Mohon pastikan foto menampilkan tampak luar bangunan rumah warga secara jelas."
        elif max_house_conf < 0.12 and effective_house_area < 0.10:
            is_house_detected = False
            reject_reason = "Bangunan rumah tidak terdeteksi secara meyakinkan pada citra foto. Mohon unggah foto fisik tampak bangunan rumah dari jarak yang memadai."

        return {
            "weights": "yolov8s-worldv2.pt",
            "is_house": is_house_detected,
            "max_house_conf": round(max_house_conf, 4),
            "max_house_area": round(max_house_area, 4),
            "best_house_label": best_house_label,
            "max_non_house_conf": round(max_non_house_conf, 4),
            "max_non_house_area": round(max_non_house_area, 4),
            "best_non_house_label": best_non_house_label,
            "reject_reason": reject_reason,
            "detections": sorted(detections, key=lambda x: x["conf"], reverse=True)[:5],
        }
    except Exception:
        return None

def read_image_unicode(path):
    """Membaca gambar secara aman dengan dukungan path Unicode dan orientasi EXIF kamera HP"""
    try:
        from PIL import Image, ImageOps
        pil_img = Image.open(path)
        pil_img = ImageOps.exif_transpose(pil_img).convert('RGB')
        return cv2.cvtColor(np.array(pil_img), cv2.COLOR_RGB2BGR)
    except Exception:
        pass

    try:
        data = np.fromfile(path, dtype=np.uint8)
        img = cv2.imdecode(data, cv2.IMREAD_COLOR)
        if img is not None:
            return img
    except Exception:
        pass

    try:
        img = cv2.imread(path)
        if img is not None:
            return img
    except Exception:
        return None

def analyze_single_image(image_path, vision_mode="auto"):
    """Menganalisis satu citra fisik hunian menggunakan Model 1 Vision (YOLO11n-cls best.pt atau YOLOv8s-worldv2)"""
    if not os.path.exists(image_path):
        return {
            "success": False,
            "is_house": False,
            "error": f"Berkas gambar tidak ditemukan: {image_path}"
        }

    img_bgr = read_image_unicode(image_path)
    if img_bgr is None:
        return {
            "success": False,
            "is_house": False,
            "error": f"Gagal membaca format citra: {os.path.basename(image_path)}"
        }

    # 1. Normalisasi Dimensi (640x480)
    h_orig, w_orig = img_bgr.shape[:2]
    target_w, target_h = 640, 480
    img_bgr = cv2.resize(img_bgr, (target_w, target_h), interpolation=cv2.INTER_AREA)
    img_rgb = cv2.cvtColor(img_bgr, cv2.COLOR_BGR2RGB)
    img_gray = cv2.cvtColor(img_bgr, cv2.COLOR_BGR2GRAY)
    img_hsv = cv2.cvtColor(img_bgr, cv2.COLOR_BGR2HSV)
    total_pix = target_w * target_h

    # 2. Entropi Shannon & Kompleksitas Informasi (NumPy)
    entropy_val = compute_shannon_entropy(img_gray)

    # 3. OpenCV: Canny Edge & Hough Lines Transform
    edges = cv2.Canny(img_gray, 50, 150)
    edge_density = float(np.count_nonzero(edges) / total_pix)

    lines = cv2.HoughLinesP(edges, 1, np.pi / 180, threshold=45, minLineLength=35, maxLineGap=12)
    horizontal_lines = 0
    vertical_lines = 0
    diagonal_lines = 0

    if lines is not None:
        for line in lines:
            line = np.asarray(line).flatten()
            if len(line) >= 4:
                x1, y1, x2, y2 = int(line[0]), int(line[1]), int(line[2]), int(line[3])
                angle = np.abs(np.arctan2(y2 - y1, x2 - x1) * 180.0 / np.pi)
                if angle < 20 or angle > 160:
                    horizontal_lines += 1
                elif 70 < angle < 110:
                    vertical_lines += 1
                else:
                    diagonal_lines += 1

    total_lines = horizontal_lines + vertical_lines + diagonal_lines

    # 4. Validasi Keaslian Citra Fisik Bangunan (Bukan Screenshot, Dokumen, Selfie, Blank)
    pixels = img_bgr.reshape(-1, 3)
    unq, counts = np.unique(pixels, axis=0, return_counts=True)
    unique_r = len(unq) / total_pix
    sorted_counts = np.sort(counts)
    top1_r = float(sorted_counts[-1] / total_pix)
    top3_r = float(np.sum(sorted_counts[-3:]) / total_pix)
    top5_r = float(np.sum(sorted_counts[-5:]) / total_pix)

    kernel = np.ones((5, 5), np.float32) / 25
    mean_sq = cv2.filter2D(img_gray.astype(np.float32)**2, -1, kernel)
    sq_mean = cv2.filter2D(img_gray.astype(np.float32), -1, kernel)**2
    local_var = np.maximum(0, mean_sq - sq_mean)
    flat_r = float(np.count_nonzero(local_var < 2.0) / total_pix)

    # Hitung standar deviasi lokal 9x9 untuk membedakan tembok plesteran halus vs kayu kasar/lapuk & grafis datar
    k9 = np.ones((9, 9), np.float32) / 81.0
    m1_9 = cv2.filter2D(img_gray.astype(np.float32), -1, k9)
    m2_9 = cv2.filter2D(img_gray.astype(np.float32)**2, -1, k9)
    local_std = np.sqrt(np.maximum(0, m2_9 - m1_9**2))
    ultra_flat_r = float(np.count_nonzero(local_std < 3.0) / total_pix)

    h_ch, s_ch, v_ch = img_hsv[:, :, 0], img_hsv[:, :, 1], img_hsv[:, :, 2]
    y_grid = np.repeat(np.arange(target_h)[:, None], target_w, axis=1)

    # Masking area non-bangunan: langit siang, ruang gelap malam, dan vegetasi/daun hijau
    day_sky = (y_grid < int(target_h * 0.48)) & (s_ch < 45) & (v_ch > 150)
    night_void = (v_ch < 25) & (local_std < 8.0)
    night_void_r = float(np.count_nonzero(night_void) / total_pix)
    green_mask = (h_ch >= 35) & (h_ch <= 88) & (s_ch >= 35) & (v_ch >= 25)
    bldg_mask = (~day_sky) & (~night_void) & (~green_mask)
    bldg_pix = max(1, int(np.count_nonzero(bldg_mask)))
    bldg_edges = float(np.count_nonzero((edges > 0) & bldg_mask) / bldg_pix)

    # Deteksi Screenshot / Flat / Blank / Logo / Diagram Vektor murni
    is_pure_solid = (top1_r > 0.80) or (top3_r > 0.90)
    is_flat_document = (flat_r > 0.80 and total_lines < 20 and edge_density < 0.015)
    is_blank = (entropy_val < 2.0 and edge_density < 0.008 and total_lines < 8)
    is_flat_graphic = (
        (unique_r < 0.04 and (top3_r > 0.45 or ultra_flat_r > 0.45)) or
        (ultra_flat_r > 0.50 and bldg_edges < 0.06 and total_lines < 30)
    )

    if is_pure_solid or is_flat_document or is_blank or is_flat_graphic:
        return {
            "success": True,
            "is_house": False,
            "validation_message": f"Foto yang Anda unggah terdeteksi berupa grafik datar, logo, screenshot, atau dokumen (bukan foto fisik bangunan rumah warga). Mohon unggah foto fisik bangunan rumah yang tampak jelas.",
        }

    # Deteksi Wajah Manusia / Selfie (proporsi kulit dominan di tengah dan minim garis arsitektur)
    h_idx_start, h_idx_end = int(target_h * 0.2), int(target_h * 0.8)
    w_idx_start, w_idx_end = int(target_w * 0.2), int(target_w * 0.8)
    center_rgb = img_rgb[h_idx_start:h_idx_end, w_idx_start:w_idx_end]
    c_r, c_g, c_b = center_rgb[:, :, 0], center_rgb[:, :, 1], center_rgb[:, :, 2]
    skin_mask = (c_r > 95) & (c_g > 40) & (c_b > 20) & (c_r > c_g) & (c_g > c_b) & ((c_r - c_g) >= 15) & ((c_r - c_b) >= 15)
    skin_ratio_center = float(np.count_nonzero(skin_mask) / (center_rgb.shape[0] * center_rgb.shape[1]))
    if skin_ratio_center > 0.45 and total_lines < 30:
        return {
            "success": True,
            "is_house": False,
            "validation_message": f"Foto yang Anda unggah teridentifikasi sebagai foto potret/wajah manusia (selfie), bukan foto fisik bangunan rumah warga.",
        }

    # Deteksi citra malam / gelap gulita / suasana horor tanpa fasad bangunan yang jelas
    dark_ratio = float(np.count_nonzero(v_ch < 50) / total_pix)
    if dark_ratio > 0.50 and total_lines < 35:
        return {
            "success": True,
            "is_house": False,
            "validation_message": "Foto yang Anda unggah teridentifikasi terlalu gelap, berkabut, atau berupa suasana malam tanpa pencahayaan fasad fisik rumah yang memadai. Mohon unggah foto fisik rumah di siang hari dengan pencahayaan cukup.",
        }

    # Deteksi Material Fisik Bangunan Berbasis Area Bangunan & Tekstur Lokal
    wood_mask = ((h_ch >= 8) & (h_ch <= 35) & (s_ch >= 30) & (s_ch <= 210) & (v_ch >= 35) & (v_ch <= 210))
    wood_ratio = float(np.count_nonzero(wood_mask) / total_pix)

    bamboo_mask = ((h_ch >= 18) & (h_ch <= 38) & (s_ch >= 35) & (s_ch <= 180) & (v_ch >= 60) & (v_ch <= 210))
    bamboo_ratio = float(np.count_nonzero(bamboo_mask) / total_pix)

    # Tembok plesteran/cat beton halus (permukaan rata local_std < 9.5, tidak termasuk papan cat cerah mencolok)
    concrete_plaster = bldg_mask & (local_std < 9.5) & (v_ch >= 105) & (s_ch <= 135)
    plaster_r = float(np.count_nonzero(concrete_plaster) / bldg_pix)

    # Fasad atas (menghindari terhalang pagar depan / tanaman bawah)
    upper_bldg = bldg_mask & (y_grid >= 40) & (y_grid <= 240)
    upper_pix = max(1, int(np.count_nonzero(upper_bldg)))
    upper_plaster_r = float(np.count_nonzero(concrete_plaster & upper_bldg) / upper_pix)

    # Cek kolong gelap khas rumah panggung kayu/semi-permanen
    lower_bldg = bldg_mask & (y_grid >= 260)
    lower_pix = max(1, int(np.count_nonzero(lower_bldg)))
    lower_dark_r = float(np.count_nonzero(lower_bldg & (v_ch < 75)) / lower_pix)

    # Material kasar/lapuk: kayu mentah berserat/kasar, bata tak diplester, seng berkarat, celah retak
    warm_wood = ((h_ch >= 4) & (h_ch <= 32) & (s_ch >= 25) & (v_ch >= 25) & (v_ch <= 200))
    dark_thresh = 45 if night_void_r > 0.15 else 85
    dark_weathered = (v_ch < dark_thresh) & (local_std >= 11.0)
    rough_mat = bldg_mask & ((warm_wood & (local_std >= 10.0)) | dark_weathered)
    rough_mat_r = float(np.count_nonzero(rough_mat) / bldg_pix)

    # Papan cat cerah (kuning/biru tua khas dinding papan kayu panggung terawat)
    bright_painted_wood = bldg_mask & ((s_ch > 135) | ((h_ch >= 85) & (h_ch <= 130) & (s_ch > 75))) & (v_ch >= 65)
    painted_wood_r = float(np.count_nonzero(bright_painted_wood) / bldg_pix)

    # GLCM Analisis Tekstur pada Area Utama Bangunan (NumPy)
    roi_gray = img_gray[60:450, 30:610]
    gray_quantized = (roi_gray // 8).astype(np.uint8)
    contrast, homogeneity = compute_glcm_contrast_homogeneity(gray_quantized)

    # 4b. Verifikasi Visual AI:
    # Jalankan YOLO11n-cls (best.pt lokal Palanro) dan YOLOv8s-worldv2 secara sinkron
    yolo_pred = None
    if vision_mode != "yolov8s-worldv2":
        yolo_pred = predict_yolo_cls(image_path)

    world_pred = predict_yolo_world(image_path)

    # Cek apakah model lokal best.pt meyakini ini adalah foto rumah warga Palanro (desil_1..desil_4)
    cls_is_strong_house = False
    if yolo_pred is not None:
        probs = yolo_pred.get("probs", {})
        top_cls = yolo_pred.get("top_class", "")
        top_conf = yolo_pred.get("confidence", 0.0)
        bukan_prob = probs.get("bukan_rumah", 0.0)
        if top_cls in ("desil_1", "desil_2", "desil_3", "desil_4") and top_conf >= 0.55 and bukan_prob < 0.30:
            cls_is_strong_house = True

    # Tahap 1: Verifikasi Objek dengan YOLOv8s-worldv2
    # Jika best.pt lokal sangat yakin foto ini adalah rumah dan struktur garis bangunan ada,
    # jangan biarkan deteksi zero-shot berkeyakinan rendah (misal salah kira atap/halaman sebagai bird) menolak foto rumah.
    if world_pred is not None and not world_pred.get("is_house", False):
        world_non_house_conf = world_pred.get("max_non_house_conf", 0.0)
        world_house_conf = world_pred.get("max_house_conf", 0.0)
        world_house_area = world_pred.get("max_house_area", 0.0)
        allow_override_by_cls = (
            cls_is_strong_house
            and total_lines >= 8
            and world_house_area >= 0.30
            and (world_non_house_conf < 0.55 or world_house_conf >= 0.12)
        )
        if not allow_override_by_cls:
            reject_msg = world_pred.get("reject_reason") or "Foto yang Anda unggah terdeteksi bukan foto fisik bangunan rumah warga. Mohon unggah foto fisik bangunan rumah yang tampak jelas."
            return {
                "success": True,
                "is_house": False,
                "validation_message": reject_msg,
                "vision_engine": "Verifikasi Citra Hunian",
                "yolo_world": world_pred,
                "yolo_probs": yolo_pred.get("probs", {}) if yolo_pred else None,
            }

    # Tahap 2: Verifikasi Geometri Bangunan (Harus memiliki garis struktural minimal bangunan)
    if (total_lines < 10 or bldg_edges < 0.012) and (world_pred is None or world_pred.get("max_house_conf", 0) < 0.30) and not cls_is_strong_house:
        return {
            "success": True,
            "is_house": False,
            "validation_message": "Struktur fisik bangunan rumah tidak terdeteksi pada citra (garis arsitektur tidak memadai). Mohon pastikan foto menampilkan tampak luar bangunan rumah warga secara jelas.",
            "vision_engine": "Verifikasi Citra Hunian",
            "yolo_world": world_pred,
        }

    # Tahap 2b: Cek jika didominasi alam/tanaman/langit tanpa adanya struktur dinding
    sky_green_ratio = float(np.count_nonzero(day_sky | green_mask) / total_pix)
    if sky_green_ratio > 0.82 and (world_pred is None or world_pred.get("max_house_area", 0) < 0.20) and not cls_is_strong_house:
        return {
            "success": True,
            "is_house": False,
            "validation_message": "Foto teridentifikasi didominasi area vegetasi alam atau langit tanpa struktur bangunan rumah yang jelas. Mohon unggah foto fisik bangunan rumah warga.",
            "vision_engine": "Verifikasi Citra Hunian",
            "yolo_world": world_pred,
        }

    # Tahap 3: Klasifikasi Kerusakan Bangunan dengan YOLO11n-cls (best.pt) jika sudah dilatih
    if yolo_pred is not None:
        probs = yolo_pred.get("probs", {})
        bukan_prob = probs.get("bukan_rumah", 0.0)
        top_cls = yolo_pred.get("top_class", "")
        top_conf = yolo_pred.get("confidence", 0.0)

        world_house_conf = world_pred.get("max_house_conf", 0.0) if world_pred else 0.0
        world_is_house = bool(world_pred and world_pred.get("is_house", False))
        # Tolak hanya jika YOLOv8s-worldv2 juga tidak mendeteksi rumah dengan jelas (cegah false positive bukan_rumah dari best.pt)
        if top_cls == "bukan_rumah" and top_conf >= 0.65 and bukan_prob >= 0.55 and (not world_is_house or world_house_conf < 0.20):
            return {
                "success": True,
                "is_house": False,
                "validation_message": "Foto yang Anda unggah teridentifikasi bukan foto fisik bangunan rumah warga (terdeteksi objek non-rumah atau struktur tidak valid). Mohon unggah foto fisik tampak bangunan rumah.",
                "vision_engine": "Verifikasi Citra Hunian",
                "yolo_probs": probs,
                "yolo_world": world_pred,
            }

    # Klasifikasi Kerusakan Fisik Hunian Berbasis 4 Desil Palanro:
    # 1. Desil 4 (Mandiri / Skor 0): Kokoh / Tembok Batu Bata Plester Modern
    # 2. Desil 1 (PKH / Skor 25): Rusak Berat / Kayu Lapuk / Bambu Gedek / Gubuk
    # 3. Desil 2 (BPNT / Skor 15): Rusak Sedang / Dinding Papan Kayu Tersusun
    # 4. Desil 3 (Beras CPP / Skor 10): Rusak Ringan / Dinding Semi-Permanen Plesteran Biasa

    # Evaluasi deteksi objek YOLO-World
    world_dets = world_pred.get("detections", []) if world_pred else []
    max_concrete_conf = max([d["conf"] for d in world_dets if d["label"] in WORLD_CONCRETE_SPECIFIC_CLASSES], default=0.0)
    max_shack_conf = max([d["conf"] for d in world_dets if d["label"] in ["shack", "hovel", "bamboo hut", "wooden shack", "dilapidated wooden shack"]], default=0.0)
    max_wooden_conf = max([d["conf"] for d in world_dets if d["label"] in WORLD_WOODEN_HOUSE_CLASSES], default=0.0)

    any_shack = (max_concrete_conf <= max_shack_conf + 0.10) and any(
        d["label"] in ["shack", "hovel", "bamboo hut", "wooden shack", "dilapidated wooden shack"] and d["conf"] >= 0.18 and d["area_ratio"] >= 0.20
        for d in world_dets
    )
    any_wooden = (max_concrete_conf <= max_wooden_conf + 0.10) and any(
        d["label"] in WORLD_WOODEN_HOUSE_CLASSES and d["conf"] >= 0.18 and d["area_ratio"] >= 0.20
        for d in world_dets
    )

    has_concrete_yolo = (
        world_pred is not None and 
        world_pred.get("best_house_label") in WORLD_CONCRETE_SPECIFIC_CLASSES and 
        world_pred.get("max_house_conf", 0) >= 0.18 and
        not any_shack and not any_wooden
    )
    has_shack_yolo = any_shack or (
        world_pred is not None and 
        world_pred.get("best_house_label") in ["shack", "hovel", "bamboo hut", "wooden shack", "dilapidated wooden shack"] and 
        world_pred.get("max_house_conf", 0) >= 0.18
    )
    has_wooden_yolo = any_wooden or (
        world_pred is not None and 
        world_pred.get("best_house_label") in WORLD_WOODEN_HOUSE_CLASSES and 
        world_pred.get("max_house_conf", 0) >= 0.12
    )

    # Evaluasi apakah bangunan permanen/mewah berskala besar (garis arsitektur padat, tanpa deteksi gubuk/kayu)
    yolo_probs_map = yolo_pred.get("probs", {}) if yolo_pred else {}
    is_grand_building = (
        world_pred is not None
        and world_pred.get("best_house_label") in (set(WORLD_CONCRETE_SPECIFIC_CLASSES) | {"building"})
        and world_pred.get("max_house_conf", 0) >= 0.45
        and world_pred.get("max_house_area", 0) >= 0.50
        and max_shack_conf == 0.0
        and max_wooden_conf == 0.0
        and total_lines >= 450
    )

    # Prioritaskan hasil langsung dari model YOLO11n-cls (best.pt) hanya jika konsisten dengan fitur fisik & YOLO-World
    yolo_top_cls = yolo_pred.get("top_class", "") if yolo_pred else ""
    yolo_top_conf = float(yolo_pred.get("confidence", 0.0)) if yolo_pred else 0.0
    yolo_direct_used = False

    cls_contradicts_concrete = (
        yolo_top_cls in ["desil_1", "rusak_berat"]
        and (
            has_concrete_yolo
            or is_grand_building
            or (plaster_r >= 0.22 and homogeneity >= 0.62 and total_lines >= 120 and bamboo_ratio < 0.08 and not has_shack_yolo)
        )
    )
    cls_contradicts_shack = (
        yolo_top_cls in ["desil_4", "kokoh_permanen"]
        and (has_shack_yolo or bamboo_ratio >= 0.12)
    )

    if yolo_pred is not None and yolo_top_conf >= 0.45 and not cls_contradicts_concrete and not cls_contradicts_shack and yolo_top_cls in [
        "desil_1", "rusak_berat",
        "desil_2", "rusak_sedang",
        "desil_3", "rusak_ringan",
        "desil_4", "kokoh_permanen",
    ]:
        yolo_direct_used = True
        if yolo_top_cls in ["desil_1", "rusak_berat"]:
            damage_score = 25
            damage_cat = "Rusak Berat / Kayu Lapuk (PKH)"
            predicted_desil_class = "desil_1"
            conf = round(yolo_top_conf, 2)
            reason = "Klasifikasi Model Training & Labeling: Rumah prioritas Desil 1 (PKH / Rusak Berat)."
        elif yolo_top_cls in ["desil_2", "rusak_sedang"]:
            damage_score = 15
            damage_cat = "Rusak Sedang / Dinding Papan (BPNT)"
            predicted_desil_class = "desil_2"
            conf = round(yolo_top_conf, 2)
            reason = "Klasifikasi Model Training & Labeling: Rumah kategori Desil 2 (BPNT / Rusak Sedang)."
        elif yolo_top_cls in ["desil_3", "rusak_ringan"]:
            damage_score = 10
            damage_cat = "Rusak Ringan / Dinding Semi-Permanen (Beras CPP)"
            predicted_desil_class = "desil_3"
            conf = round(yolo_top_conf, 2)
            reason = "Klasifikasi Model Training & Labeling: Rumah kategori Desil 3 (Beras CPP / Rusak Ringan)."
        else:
            damage_score = 0
            damage_cat = "Kokoh / Tembok Batu Bata Plester (Mandiri)"
            predicted_desil_class = "desil_4"
            conf = round(yolo_top_conf, 2)
            reason = "Klasifikasi Model Training & Labeling: Rumah kokoh permanen Desil 4 (Mandiri)."

    if not yolo_direct_used:
        yolo_cls_says_kokoh = (yolo_pred is not None and yolo_top_cls in ["kokoh_permanen", "desil_4"] and yolo_top_conf >= 0.35)
        yolo_cls_says_rusak_berat = (yolo_pred is not None and yolo_top_cls in ["rusak_berat", "desil_1"] and yolo_top_conf >= 0.35)

        # 1. Ciri fisik Desil 4 (Mandiri / 0 Poin - Permanen kokoh, plester rapi & terawat)
        is_desil_4 = not any_shack and not any_wooden and (
            is_grand_building or
            (has_concrete_yolo and lower_dark_r < 0.20 and rough_mat_r < 0.42) or
            (plaster_r >= 0.28 and homogeneity >= 0.58 and rough_mat_r < 0.45 and lower_dark_r < 0.20) or
            (plaster_r >= 0.24 and homogeneity >= 0.56 and rough_mat_r < 0.36 and lower_dark_r < 0.18 and wood_ratio < 0.18 and bamboo_ratio < 0.08) or
            (upper_plaster_r >= 0.25 and rough_mat_r < 0.30 and lower_dark_r < 0.15) or
            (yolo_cls_says_kokoh and plaster_r >= 0.20 and lower_dark_r < 0.18)
        )

        # 2. Ciri fisik Desil 1 (PKH / 25 Poin - Rusak Berat / bambu lapuk / tidak permanen)
        is_desil_1 = not is_desil_4 and (
            (has_shack_yolo and rough_mat_r >= 0.20) or
            (bamboo_ratio >= 0.09 and plaster_r < 0.20) or
            (rough_mat_r >= 0.38 and plaster_r < 0.18) or
            (lower_dark_r >= 0.18 and rough_mat_r >= 0.24 and plaster_r < 0.20) or
            (wood_ratio >= 0.22 and rough_mat_r >= 0.28 and plaster_r < 0.18) or
            (yolo_cls_says_rusak_berat and (rough_mat_r >= 0.25 or wood_ratio >= 0.18 or lower_dark_r >= 0.15 or bamboo_ratio >= 0.09) and plaster_r < 0.22)
        )

        # 3. Ciri fisik Desil 2 (BPNT / 15 Poin - Semi-permanen / bata kasar / rusak sedang)
        is_desil_2 = not is_desil_4 and not is_desil_1 and (
            has_wooden_yolo or
            wood_ratio >= 0.12 or
            (rough_mat_r >= 0.22 and plaster_r < 0.26) or
            (plaster_r < 0.22 and (bldg_edges >= 0.14 or lower_dark_r >= 0.08))
        )

        if is_desil_4:
            damage_score = 0
            damage_cat = "Kokoh / Tembok Batu Bata Plester (Mandiri)"
            predicted_desil_class = "desil_4"
            conf = 0.86 if (is_grand_building or has_concrete_yolo) else 0.76
            reason = "Kondisi fisik hunian: Rumah batu / beton bertembok permanen kokoh (Kategori Desil 4 Mandiri / Non-Bansos)."
        elif is_desil_1:
            damage_score = 25
            damage_cat = "Rusak Berat / Kayu Lapuk (PKH)"
            predicted_desil_class = "desil_1"
            conf = 0.85 if has_shack_yolo else 0.75
            reason = "Kondisi fisik hunian: Rumah panggung kayu lapuk / anyaman bambu / non-permanen membutuhkan perbaikan mendesak (Prioritas Desil 1 PKH)."
        elif is_desil_2:
            damage_score = 15
            damage_cat = "Rusak Sedang / Dinding Papan (BPNT)"
            predicted_desil_class = "desil_2"
            conf = 0.83 if has_wooden_yolo else 0.73
            reason = "Kondisi fisik hunian: Rumah kayu papan / semi-permanen atau bata belum diplester (Kategori Desil 2 Sembako BPNT)."
        else:
            damage_score = 10
            damage_cat = "Rusak Ringan / Dinding Plester Kusam (Beras CPP)"
            predicted_desil_class = "desil_3"
            conf = 0.72
            reason = "Kondisi fisik hunian: Rumah permanen berplester dengan keausan ringan/cat kusam (Kategori Desil 3 Bantuan Beras CPP)."

    vision_engine = "Verifikasi Citra Hunian (Model 1 Vision)"

    return {
        "success": True,
        "is_house": True,
        "image_path": image_path,
        "file_name": os.path.basename(image_path),
        "damage_score": damage_score,
        "damage_cat": damage_cat,
        "predicted_desil": predicted_desil_class or ("desil_1" if damage_score == 25 else ("desil_2" if damage_score == 15 else ("desil_3" if damage_score == 10 else "desil_4"))),
        "confidence": conf,
        "vision_engine": vision_engine,
        "yolo_probs": yolo_pred["probs"] if yolo_pred else None,
        "yolo_world": world_pred,
        "reason": reason,
        "metrics": {
            "contrast": round(contrast, 2),
            "homogeneity": round(homogeneity, 2),
            "wood_ratio": round(wood_ratio, 3),
            "bamboo_ratio": round(bamboo_ratio, 3),
            "plaster_ratio": round(plaster_r, 3),
            "rough_material_ratio": round(rough_mat_r, 3),
            "edge_density": round(bldg_edges, 4),
            "total_lines": total_lines
        }
    }

def validate_same_house_consistency(results):
    """
    Validasi konsistensi multi-foto agar pengguna TIDAK bisa melakukan prediksi
    dengan objek rumah yang berbeda dalam 1 kali sesi prediksi.
    """
    n = len(results)
    if n <= 1:
        return True, ""

    for i in range(n):
        for j in range(i + 1, n):
            res_a = results[i]
            res_b = results[j]
            file_a = res_a.get("file_name", f"Foto {i+1}")
            file_b = res_b.get("file_name", f"Foto {j+1}")

            score_a = res_a.get("damage_score", 0)
            score_b = res_b.get("damage_score", 0)
            desil_a = res_a.get("predicted_desil", "desil_4")
            desil_b = res_b.get("predicted_desil", "desil_4")

            met_a = res_a.get("metrics", {})
            met_b = res_b.get("metrics", {})
            wood_a = met_a.get("wood_ratio", 0.0)
            wood_b = met_b.get("wood_ratio", 0.0)
            plaster_a = met_a.get("plaster_ratio", 0.0)
            plaster_b = met_b.get("plaster_ratio", 0.0)
            rough_a = met_a.get("rough_material_ratio", 0.0)
            rough_b = met_b.get("rough_material_ratio", 0.0)

            score_diff = abs(score_a - score_b)
            wood_diff = abs(wood_a - wood_b)
            plaster_diff = abs(plaster_a - plaster_b)
            rough_diff = abs(rough_a - rough_b)

            # Kondisi 1: Perbedaan ekstrem skor / kategori Desil (misal Desil 1 vs Desil 4)
            # Satu foto rusak berat kayu/bambu lapuk (25) dan satu foto tembok batu/beton kokoh rapi (0)
            if score_diff >= 20 and (wood_diff >= 0.18 or plaster_diff >= 0.15 or rough_diff >= 0.20):
                msg = (
                    f"Terdeteksi Inkonsistensi Objek Rumah: Foto '{file_a}' ({res_a.get('damage_cat')}) dan "
                    f"foto '{file_b}' ({res_b.get('damage_cat')}) terindikasi berasal dari objek bangunan rumah yang BERBEDA. "
                    "Satu kali sesi prediksi bansos hanya diperuntukkan untuk 1 objek rumah yang sama (tampak depan, samping, dan belakang)."
                )
                return False, msg

            # Kondisi 2: Material sangat kontras dan kelas Desil berseberangan
            if (desil_a == "desil_1" and desil_b in ("desil_3", "desil_4")) or (desil_b == "desil_1" and desil_a in ("desil_3", "desil_4")):
                if wood_diff >= 0.25 or plaster_diff >= 0.22 or rough_diff >= 0.25:
                    msg = (
                        f"Terdeteksi Inkonsistensi Objek Rumah: Foto '{file_a}' tergolong {desil_a.upper()} sedangkan "
                        f"foto '{file_b}' tergolong {desil_b.upper()} dengan material yang bertolak belakang. "
                        "Mohon pastikan seluruh foto yang diunggah berasal dari 1 objek rumah warga yang sama."
                    )
                    return False, msg

    return True, ""


def analyze_housing_batch(image_paths, vision_mode="auto"):
    """Menganalisis 1 atau banyak gambar fisik hunian dan mengisi 4 indikator otomatis"""
    if not image_paths:
        return {
            "success": False,
            "is_house": False,
            "error": "Tidak ada berkas citra yang diunggah."
        }

    results = []
    for p in image_paths:
        res = analyze_single_image(p, vision_mode=vision_mode)
        results.append(res)
        # Jika ada citra yang divalidasi BUKAN rumah (misal upload foto selfie / screenshot / orang)
        if not res.get("is_house", False):
            return res

    # Validasi konsistensi rumah yang sama: Tolak jika foto berasal dari rumah yang berbeda
    is_same, diff_house_msg = validate_same_house_consistency(results)
    if not is_same:
        return {
            "success": False,
            "is_house": True,
            "is_same_house": False,
            "different_house_detected": True,
            "error": diff_house_msg,
            "validation_message": diff_house_msg,
            "num_photos": len(results)
        }

    n = len(results)

    labels_map = {
        "depan": {
            25: "Desil 1: Rusak Berat / Kayu Lapuk (PKH)",
            15: "Desil 2: Rusak Sedang / Dinding Papan (BPNT)",
            10: "Desil 3: Rusak Ringan / Dinding Semi-Permanen (Beras CPP)",
            0: "Desil 4: Kokoh / Tembok Batu Bata Plester (Mandiri)"
        },
        "samping_kiri": {
            25: "Desil 1: Rusak Berat / Dinding Terbuka (PKH)",
            15: "Desil 2: Rusak Sedang / Dinding Kayu Papan (BPNT)",
            10: "Desil 3: Rusak Ringan / Plesteran Cukup Rapi (Beras CPP)",
            0: "Desil 4: Kokoh / Dinding Bata Permanen (Mandiri)"
        },
        "samping_kanan": {
            25: "Desil 1: Rusak Berat / Kayu Lapuk Retak (PKH)",
            15: "Desil 2: Rusak Sedang / Dinding Papan Kayu (BPNT)",
            10: "Desil 3: Rusak Ringan / Semi-Permanen Cukup Baik (Beras CPP)",
            0: "Desil 4: Kokoh / Tembok Plester Rapi (Mandiri)"
        },
        "belakang": {
            25: "Desil 1: Rusak Berat / Dinding Darurat (PKH)",
            15: "Desil 2: Rusak Sedang / Dinding Kayu / Seng (BPNT)",
            10: "Desil 3: Rusak Ringan / Dinding Cukup Layak (Beras CPP)",
            0: "Desil 4: Kokoh / Dinding Plesteran Kuat (Mandiri)"
        }
    }

    s_depan = results[0]["damage_score"]
    r_depan = f"Foto Tampak Depan: {results[0]['reason']}"

    extracted = {
        "depan": {
            "skor": s_depan,
            "label": f"{labels_map['depan'][s_depan]} (+{s_depan} Poin)",
            "confidence": 0.90,
            "reason": r_depan
        },
        "dinding": {
            "skor": s_depan,
            "label": f"{labels_map['depan'][s_depan]} (+{s_depan} Poin)"
        },
        "samping_kiri": None,
        "lantai": None,
        "samping_kanan": None,
        "ruang_tamu": None,
        "belakang": None,
        "listrik": None,
    }

    if n >= 2:
        s_kiri = results[1]["damage_score"]
        extracted["samping_kiri"] = {
            "skor": s_kiri,
            "label": f"{labels_map['samping_kiri'][s_kiri]} (+{s_kiri} Poin)",
            "confidence": 0.88,
            "reason": f"Foto Samping Kiri: {results[1]['reason']}"
        }
        extracted["lantai"] = {
            "skor": s_kiri,
            "label": f"{labels_map['samping_kiri'][s_kiri]} (+{s_kiri} Poin)"
        }

    if n >= 3:
        s_kanan = results[2]["damage_score"]
        extracted["samping_kanan"] = {
            "skor": s_kanan,
            "label": f"{labels_map['samping_kanan'][s_kanan]} (+{s_kanan} Poin)",
            "confidence": 0.88,
            "reason": f"Foto Samping Kanan: {results[2]['reason']}"
        }
        extracted["ruang_tamu"] = {
            "skor": s_kanan,
            "label": f"{labels_map['samping_kanan'][s_kanan]} (+{s_kanan} Poin)"
        }

    if n >= 4:
        s_belakang = results[3]["damage_score"]
        extracted["belakang"] = {
            "skor": s_belakang,
            "label": f"{labels_map['belakang'][s_belakang]} (+{s_belakang} Poin)",
            "confidence": 0.89,
            "reason": f"Foto Belakang: {results[3]['reason']}"
        }
        extracted["listrik"] = {
            "skor": s_belakang,
            "label": f"{labels_map['belakang'][s_belakang]} (+{s_belakang} Poin)"
        }

    engine_label = "Verifikasi Citra Hunian"

    return {
        "success": True,
        "is_house": True,
        "num_photos": n,
        "vision_engine": engine_label,
        "predicted_desil": results[0].get("predicted_desil", "desil_4"),
        "validation_message": f"Foto fisik bangunan rumah warga berhasil diverifikasi ({n} foto).",
        "extracted_indicators": extracted,
        "individual_results": [
            {
                "file_name": r["file_name"],
                "damage_score": r["damage_score"],
                "damage_cat": r["damage_cat"],
                "predicted_desil": r.get("predicted_desil", "desil_4"),
                "confidence": r.get("confidence"),
                "vision_engine": r.get("vision_engine"),
                "reason": r["reason"]
            }
            for r in results
        ]
    }


if __name__ == "__main__":
    parser = argparse.ArgumentParser(description="Ekstraksi fitur citra rumah Palanro (Model 1 Vision)")
    parser.add_argument("--vision", choices=["auto", "yolo11n-cls", "yolov8s-worldv2"], default="auto")
    parser.add_argument("images", nargs="*")
    args = parser.parse_args()

    if not args.images:
        print(json.dumps({
            "success": False,
            "error": "Path berkas gambar diperlukan sebagai argumen."
        }))
        sys.exit(1)

    result = analyze_housing_batch(args.images, vision_mode=args.vision)
    print(json.dumps(result, ensure_ascii=False))
