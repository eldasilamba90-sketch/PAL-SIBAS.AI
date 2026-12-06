#!/usr/bin/env bash
set -euo pipefail

# Skrip Inisialisasi Python Virtual Environment (.venv) untuk Server Linux PAL-SIBAS.AI
PROJECT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$PROJECT_DIR"

PYTHON_BIN="${PYTHON_BIN:-python3}"

if ! command -v "$PYTHON_BIN" >/dev/null 2>&1; then
    echo "[ERROR] $PYTHON_BIN tidak ditemukan. Install Python 3.10+ terlebih dahulu."
    exit 1
fi

echo "[1/4] Membuat virtual environment di $PROJECT_DIR/.venv ..."
"$PYTHON_BIN" -m venv .venv

echo "[2/4] Memperbarui pip, setuptools, wheel ..."
.venv/bin/python -m pip install --upgrade pip setuptools wheel

echo "[3/4] Menginstal dependensi dari requirements.txt ..."
.venv/bin/pip install -r requirements.txt

echo "[4/4] Memverifikasi modul Python (cv2, numpy, PIL, ultralytics, inference_sdk) ..."
OPENBLAS_NUM_THREADS=1 OMP_NUM_THREADS=1 MKL_NUM_THREADS=1 .venv/bin/python -c "import cv2, numpy, PIL, ultralytics, inference_sdk; print('Python OK | ultralytics:', ultralytics.__version__, '| cv2:', cv2.__version__, '| numpy:', numpy.__version__)"

echo ""
echo "Selesai! Tambahkan baris berikut ke file .env di server:"
echo "PYTHON_BINARY=$PROJECT_DIR/.venv/bin/python"
