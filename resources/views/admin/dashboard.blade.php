@extends('layouts.admin')

@section('title', 'Panel Administrator - PAL-SIBAS.AI')

@section('content')
<div class="space-y-6">

    <!-- Flash Message Notifikasi (Reusable Alert Component) -->
    <x-flash-messages />

    <!-- ============================================================== -->
    <!-- 1. DASHBOARD RINGKASAN & STATISTIK SISTEM                      -->
    <!-- ============================================================== -->
    @include('admin.partials.section-dashboard')

    <!-- ============================================================== -->
    <!-- 2. DATA RUMAH WARGA                                            -->
    <!-- ============================================================== -->
    @include('admin.partials.section-warga')

    <!-- ============================================================== -->
    <!-- 3. ANALISIS & PENILAIAN: ASESMEN KELAYAKAN BANSOS              -->
    <!-- ============================================================== -->
    @include('admin.partials.section-prediksi')

    <!-- ============================================================== -->
    <!-- 3.1 ANALISIS & PENILAIAN: STUDIO LABELING 4 DESIL              -->
    <!-- ============================================================== -->
    @include('admin.partials.section-labeling')

    <!-- ============================================================== -->
    <!-- 4. ANALISIS & PENILAIAN: PELATIHAN MODEL (OLS)                 -->
    <!-- ============================================================== -->
    @include('admin.partials.section-training')

    <!-- ============================================================== -->
    <!-- 5. ANALISIS & PENILAIAN: EVALUASI AKURASI MODEL                -->
    <!-- ============================================================== -->
    @include('admin.partials.section-monitoring')

    <!-- ============================================================== -->
    <!-- 6. KONFIGURASI & KONTEN: BOBOT & REGULASI                      -->
    <!-- ============================================================== -->
    @include('admin.partials.section-kriteria')

    <!-- ============================================================== -->
    <!-- 7. KONFIGURASI & KONTEN: KELOLA KONTEN FAQ                     -->
    <!-- ============================================================== -->
    @include('admin.partials.section-faq')

    <!-- ============================================================== -->
    <!-- 8. PROFIL ADMINISTRATOR & PENGATURAN KEAMANAN                  -->
    <!-- ============================================================== -->
    @include('admin.partials.section-profile')

</div>

<!-- ============================================================== -->
<!-- MODALS INPUT, EDIT, DETAIL & KONFIRMASI TINDAKAN               -->
<!-- ============================================================== -->
@include('admin.partials.modals')

@endsection

@include('admin.partials.scripts')
