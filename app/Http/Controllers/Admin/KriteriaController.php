<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\KriteriaIndikator;
use App\Models\RegulasiDesil;

class KriteriaController extends Controller
{
    /**
     * Tampilkan seluruh daftar kriteria dan bobot poin
     */
    public function index(Request $request)
    {
        $kriteria = KriteriaIndikator::orderBy('id_kriteria')->get();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $kriteria,
                'grouped' => $kriteria->groupBy('nama_indikator'),
            ]);
        }

        return redirect()->route('admin.dashboard', ['#kriteria']);
    }

    /**
     * Tambah opsi sub-kriteria / indikator baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_indikator' => ['required', 'string', 'max:150'],
            'sub_kondisi' => ['required', 'string', 'max:150'],
            'bobot_poin' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        // Non-Auto Increment Primary Key
        $idKriteria = (int) (date('ymdHis') . rand(10, 99));

        $item = KriteriaIndikator::create([
            'id_kriteria' => $idKriteria,
            'nama_indikator' => $validated['nama_indikator'],
            'sub_kondisi' => $validated['sub_kondisi'],
            'bobot_poin' => $validated['bobot_poin'],
        ]);

        return response()->json([
            'success' => true,
            'message' => "Parameter '{$item->sub_kondisi}' ({$item->nama_indikator}) berhasil ditambahkan.",
            'data' => $item,
        ]);
    }

    /**
     * Perbarui data kriteria / sub-kondisi dan bobot poin
     */
    public function update(Request $request, $id)
    {
        $item = KriteriaIndikator::find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Parameter kriteria tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'sub_kondisi' => ['required', 'string', 'max:150'],
            'bobot_poin' => ['required', 'numeric', 'min:0', 'max:100'],
            'nama_indikator' => ['nullable', 'string', 'max:150'],
        ]);

        $item->sub_kondisi = $validated['sub_kondisi'];
        $item->bobot_poin = $validated['bobot_poin'];
        if (!empty($validated['nama_indikator'])) {
            $item->nama_indikator = $validated['nama_indikator'];
        }
        $item->save();

        return response()->json([
            'success' => true,
            'message' => "Parameter '{$item->sub_kondisi}' berhasil diperbarui ({$item->bobot_poin} Poin).",
            'data' => $item,
        ]);
    }

    /**
     * Perbarui bobot seluruh indikator secara massal (Batch Update)
     */
    public function updateBatch(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_kriteria' => ['required', 'integer'],
            'items.*.sub_kondisi' => ['required', 'string', 'max:150'],
            'items.*.bobot_poin' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        DB::beginTransaction();
        try {
            foreach ($validated['items'] as $it) {
                KriteriaIndikator::where('id_kriteria', $it['id_kriteria'])->update([
                    'sub_kondisi' => $it['sub_kondisi'],
                    'bobot_poin' => $it['bobot_poin'],
                    'updated_at' => now(),
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Seluruh parameter bobot indikator berhasil disimpan dan disinkronisasi.',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui parameter: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Hapus opsi parameter kriteria
     */
    public function destroy($id)
    {
        $item = KriteriaIndikator::find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Parameter kriteria tidak ditemukan.',
            ], 404);
        }

        $nama = $item->sub_kondisi;
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => "Parameter kriteria '{$nama}' berhasil dihapus.",
        ]);
    }

    /**
     * Tambah kartu Desil (Landasan Hukum & Penyaluran Resmi)
     */
    public function storeRegulasi(Request $request)
    {
        $validated = $request->validate([
            'kode_desil' => ['required', 'string', 'max:30', 'unique:regulasi_desil,kode_desil'],
            'urutan' => ['nullable', 'integer', 'min:1', 'max:99'],
            'badge_desil' => ['required', 'string', 'max:100'],
            'lembaga' => ['required', 'string', 'max:100'],
            'judul' => ['required', 'string', 'max:200'],
            'label_alokasi' => ['required', 'string', 'max:100'],
            'nilai_alokasi' => ['required', 'string', 'max:100'],
            'satuan_alokasi' => ['nullable', 'string', 'max:50'],
            'deskripsi' => ['required', 'string'],
            'dasar_hukum' => ['required', 'string', 'max:200'],
            'warna' => ['nullable', 'string', 'in:rose,amber,blue,emerald,indigo'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);

        $card = RegulasiDesil::create([
            'kode_desil' => $validated['kode_desil'],
            'urutan' => $validated['urutan'] ?? (RegulasiDesil::max('urutan') + 1),
            'badge_desil' => $validated['badge_desil'],
            'lembaga' => $validated['lembaga'],
            'judul' => $validated['judul'],
            'label_alokasi' => $validated['label_alokasi'],
            'nilai_alokasi' => $validated['nilai_alokasi'],
            'satuan_alokasi' => $validated['satuan_alokasi'] ?? '',
            'deskripsi' => $validated['deskripsi'],
            'dasar_hukum' => $validated['dasar_hukum'],
            'warna' => $validated['warna'] ?? 'rose',
            'status_aktif' => $request->boolean('status_aktif', true),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Kartu regulasi '{$card->badge_desil}' berhasil ditambahkan.",
            'data' => $card,
        ]);
    }

    /**
     * Perbarui kartu Desil (Landasan Hukum & Penyaluran Resmi)
     */
    public function updateRegulasi(Request $request, $id)
    {
        $card = RegulasiDesil::find($id);

        if (!$card) {
            return response()->json([
                'success' => false,
                'message' => 'Data kartu regulasi Desil tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'urutan' => ['nullable', 'integer', 'min:1', 'max:99'],
            'badge_desil' => ['required', 'string', 'max:100'],
            'lembaga' => ['required', 'string', 'max:100'],
            'judul' => ['required', 'string', 'max:200'],
            'label_alokasi' => ['required', 'string', 'max:100'],
            'nilai_alokasi' => ['required', 'string', 'max:100'],
            'satuan_alokasi' => ['nullable', 'string', 'max:50'],
            'deskripsi' => ['required', 'string'],
            'dasar_hukum' => ['required', 'string', 'max:200'],
            'warna' => ['nullable', 'string', 'in:rose,amber,blue,emerald,indigo'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);

        $card->fill([
            'urutan' => $validated['urutan'] ?? $card->urutan,
            'badge_desil' => $validated['badge_desil'],
            'lembaga' => $validated['lembaga'],
            'judul' => $validated['judul'],
            'label_alokasi' => $validated['label_alokasi'],
            'nilai_alokasi' => $validated['nilai_alokasi'],
            'satuan_alokasi' => $validated['satuan_alokasi'] ?? '',
            'deskripsi' => $validated['deskripsi'],
            'dasar_hukum' => $validated['dasar_hukum'],
            'warna' => $validated['warna'] ?? $card->warna,
            'status_aktif' => $request->has('status_aktif') ? $request->boolean('status_aktif') : $card->status_aktif,
        ]);
        $card->save();

        return response()->json([
            'success' => true,
            'message' => "Kartu '{$card->badge_desil}' berhasil diperbarui dan disinkronkan ke halaman /kriteria.",
            'data' => $card,
        ]);
    }

    /**
     * Hapus kartu regulasi Desil
     */
    public function destroyRegulasi($id)
    {
        $card = RegulasiDesil::find($id);

        if (!$card) {
            return response()->json([
                'success' => false,
                'message' => 'Data kartu regulasi Desil tidak ditemukan.',
            ], 404);
        }

        $judul = $card->badge_desil;
        $card->delete();

        return response()->json([
            'success' => true,
            'message' => "Kartu '{$judul}' berhasil dihapus.",
        ]);
    }
}

