<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faq;

class FaqController extends Controller
{
    /**
     * Tampilkan semua daftar FAQ
     */
    public function index(Request $request)
    {
        $faqs = Faq::orderBy('urutan')->orderBy('id')->get();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $faqs,
            ]);
        }

        return redirect()->route('admin.dashboard', ['#faq']);
    }

    /**
     * Tambah pertanyaan FAQ baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pertanyaan' => ['required', 'string', 'max:500'],
            'jawaban' => ['required', 'string'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'nama_kategori' => ['nullable', 'string', 'max:100'],
            'dasar_regulasi' => ['nullable', 'string', 'max:255'],
        ]);

        $kategoriInput = $validated['kategori'] ?? 'kriteria';
        $kategoriCode = 'kriteria';
        $namaKategori = $validated['nama_kategori'] ?? 'Kriteria Bansos';

        $lower = strtolower($kategoriInput);
        if (str_contains($lower, 'ai') || str_contains($lower, 'prediksi') || str_contains($lower, 'model')) {
            $kategoriCode = 'ai';
            if (empty($validated['nama_kategori'])) {
                $namaKategori = 'Model Prediksi AI';
            }
        } elseif (str_contains($lower, 'prosedur') || str_contains($lower, 'syarat') || str_contains($lower, 'palanro')) {
            $kategoriCode = 'prosedur';
            if (empty($validated['nama_kategori'])) {
                $namaKategori = 'Prosedur Palanro';
            }
        } else {
            $kategoriCode = 'kriteria';
            if (empty($validated['nama_kategori'])) {
                $namaKategori = $kategoriInput;
            }
        }

        $maxUrutan = Faq::max('urutan') ?? 0;

        $faq = Faq::create([
            'pertanyaan' => $validated['pertanyaan'],
            'jawaban' => $validated['jawaban'],
            'kategori' => $kategoriCode,
            'nama_kategori' => $namaKategori,
            'dasar_regulasi' => $validated['dasar_regulasi'] ?? 'Standar Pelayanan Publik Kelurahan Palanro & Kemensos RI',
            'urutan' => $maxUrutan + 1,
            'status_aktif' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pertanyaan FAQ baru berhasil disimpan.',
            'data' => $faq,
        ]);
    }

    /**
     * Perbarui data pertanyaan dan jawaban FAQ
     */
    public function update(Request $request, $id)
    {
        $faq = Faq::find($id);

        if (!$faq) {
            return response()->json([
                'success' => false,
                'message' => 'Konten FAQ tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'pertanyaan' => ['required', 'string', 'max:500'],
            'jawaban' => ['required', 'string'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'nama_kategori' => ['nullable', 'string', 'max:100'],
            'dasar_regulasi' => ['nullable', 'string', 'max:255'],
        ]);

        $kategoriInput = $validated['kategori'] ?? $faq->kategori;
        $kategoriCode = $faq->kategori;
        $namaKategori = $validated['nama_kategori'] ?? $faq->nama_kategori;

        $lower = strtolower($kategoriInput);
        if (str_contains($lower, 'ai') || str_contains($lower, 'prediksi') || str_contains($lower, 'model')) {
            $kategoriCode = 'ai';
            $namaKategori = $namaKategori ?: 'Model Prediksi AI';
        } elseif (str_contains($lower, 'prosedur') || str_contains($lower, 'syarat') || str_contains($lower, 'palanro')) {
            $kategoriCode = 'prosedur';
            $namaKategori = $namaKategori ?: 'Prosedur Palanro';
        } else {
            $kategoriCode = 'kriteria';
            $namaKategori = $namaKategori ?: $kategoriInput;
        }

        $faq->pertanyaan = $validated['pertanyaan'];
        $faq->jawaban = $validated['jawaban'];
        $faq->kategori = $kategoriCode;
        $faq->nama_kategori = $namaKategori;
        if (isset($validated['dasar_regulasi'])) {
            $faq->dasar_regulasi = $validated['dasar_regulasi'];
        }
        $faq->save();

        return response()->json([
            'success' => true,
            'message' => 'Konten FAQ berhasil diperbarui.',
            'data' => $faq,
        ]);
    }

    /**
     * Hapus pertanyaan FAQ
     */
    public function destroy($id)
    {
        $faq = Faq::find($id);

        if (!$faq) {
            return response()->json([
                'success' => false,
                'message' => 'Konten FAQ tidak ditemukan.',
            ], 404);
        }

        $tanya = $faq->pertanyaan;
        $faq->delete();

        return response()->json([
            'success' => true,
            'message' => "FAQ '{$tanya}' berhasil dihapus.",
        ]);
    }
}

