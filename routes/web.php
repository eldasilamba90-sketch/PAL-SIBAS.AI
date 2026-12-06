<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DataRumahPublikController;
use App\Http\Controllers\KriteriaPublikController;
use App\Http\Controllers\PrediksiPublikController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\TrainingController;
use App\Http\Controllers\Admin\PrediksiController;
use App\Http\Controllers\Admin\MonitoringController;
use App\Http\Controllers\Admin\LabelingController;
use App\Http\Controllers\Admin\KriteriaController;
use App\Http\Controllers\Admin\FaqController;

/*
|--------------------------------------------------------------------------
| Web Routes Publik PAL-SIBAS.AI
|--------------------------------------------------------------------------
*/
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::post('/beranda/quick-simpan', [BerandaController::class, 'quickSimpan'])->name('beranda.quick_simpan');

Route::get('/prediksi', [PrediksiPublikController::class, 'index'])->name('prediksi');
Route::post('/prediksi/ekstrak-foto', [PrediksiPublikController::class, 'ekstrakFoto'])->name('prediksi.ekstrak_foto');
Route::post('/prediksi/simpan', [PrediksiPublikController::class, 'simpan'])->name('prediksi.simpan');

Route::get('/data-rumah', [DataRumahPublikController::class, 'index'])->name('data-rumah');
Route::get('/data-rumah/detail/{id}', [DataRumahPublikController::class, 'show'])->name('data-rumah.detail');
Route::get('/data-rumah/export', [DataRumahPublikController::class, 'exportCsv'])->name('data-rumah.export');
Route::get('/data-rumah/export-csv', [DataRumahPublikController::class, 'exportCsv'])->name('data-rumah.export_csv');

Route::get('/kriteria', [KriteriaPublikController::class, 'index'])->name('kriteria');
Route::view('/developer', 'pages.developer')->name('developer');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/llms.txt', [SeoController::class, 'llms'])->name('seo.llms');
Route::get('/llms-full.txt', [SeoController::class, 'llmsFull'])->name('seo.llms_full');
Route::get('/seo.json', [SeoController::class, 'seoJson'])->name('seo.json');

/*
|--------------------------------------------------------------------------
| Autentikasi Admin Kelurahan
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Pemulihan Kata Sandi (Lupa Password, OTP & Ganti Kata Sandi)
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendOtp'])->name('password.email');
Route::get('/verify-otp', [AuthController::class, 'showVerifyOtp'])->name('password.otp.show');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('password.otp.verify');
Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('password.otp.resend');
Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

/*
|--------------------------------------------------------------------------
| Panel Admin (Dilindungi Auth & Role Middleware)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/data-rumah', [AdminController::class, 'storeDataRumah'])->name('admin.data-rumah.store');
    Route::get('/data-rumah/{id}', [AdminController::class, 'showDataRumah'])->name('admin.data-rumah.show');
    Route::match(['put', 'post'], '/data-rumah/{id}', [AdminController::class, 'updateDataRumah'])->name('admin.data-rumah.update');
    Route::delete('/data-rumah/{id}', [AdminController::class, 'destroyDataRumah'])->name('admin.data-rumah.destroy');
    Route::post('/training', [TrainingController::class, 'runTraining'])->name('admin.training.run');
    Route::post('/training/reset-all', [TrainingController::class, 'resetAll'])->name('admin.training.reset_all');
    Route::get('/training/history', [TrainingController::class, 'history'])->name('admin.training.history');
    Route::get('/training/{id}', [TrainingController::class, 'show'])->name('admin.training.show');
    Route::post('/training/{id}/activate', [TrainingController::class, 'activate'])->name('admin.training.activate');
    Route::delete('/training/{id}', [TrainingController::class, 'destroy'])->name('admin.training.destroy');
    Route::post('/prediksi/detect', [PrediksiController::class, 'detectPhoto'])->name('admin.prediksi.detect');
    Route::post('/prediksi/execute', [PrediksiController::class, 'execute'])->name('admin.prediksi.execute');
    Route::get('/prediksi/history', [PrediksiController::class, 'history'])->name('admin.prediksi.history');
    Route::get('/monitoring/stats', [MonitoringController::class, 'stats'])->name('admin.monitoring.stats');
    Route::post('/monitoring/switch/{id}', [MonitoringController::class, 'switchModel'])->name('admin.monitoring.switch');
    Route::post('/monitoring/evaluate', [MonitoringController::class, 'evaluateLive'])->name('admin.monitoring.evaluate');

    // Studio Labeling 4 Desil Palanro
    Route::get('/labeling', [LabelingController::class, 'index'])->name('admin.labeling.index');
    Route::get('/labeling/image/{filename}', [LabelingController::class, 'serveImage'])->name('admin.labeling.image');
    Route::post('/labeling/upload', [LabelingController::class, 'upload'])->name('admin.labeling.upload');
    Route::post('/labeling/update', [LabelingController::class, 'updateLabel'])->name('admin.labeling.update');
    Route::post('/labeling/batch', [LabelingController::class, 'batchUpdate'])->name('admin.labeling.batch');
    Route::post('/labeling/auto-extract', [LabelingController::class, 'autoExtract'])->name('admin.labeling.auto_extract');
    Route::post('/labeling/delete', [LabelingController::class, 'deleteImage'])->name('admin.labeling.delete');
    Route::post('/labeling/batch-delete', [LabelingController::class, 'batchDelete'])->name('admin.labeling.batch_delete');
    Route::post('/labeling/clear-all', [LabelingController::class, 'clearAll'])->name('admin.labeling.clear_all');
    Route::get('/labeling/export', [LabelingController::class, 'exportZip'])->name('admin.labeling.export');
    Route::post('/labeling/train-now', [LabelingController::class, 'trainNow'])->name('admin.labeling.train_now');

    Route::get('/kriteria', [KriteriaController::class, 'index'])->name('admin.kriteria.index');
    Route::post('/kriteria', [KriteriaController::class, 'store'])->name('admin.kriteria.store');
    Route::put('/kriteria/regulasi/{id}', [KriteriaController::class, 'updateRegulasi'])->name('admin.kriteria.regulasi.update');
    Route::post('/kriteria/regulasi', [KriteriaController::class, 'storeRegulasi'])->name('admin.kriteria.regulasi.store');
    Route::delete('/kriteria/regulasi/{id}', [KriteriaController::class, 'destroyRegulasi'])->name('admin.kriteria.regulasi.destroy');
    Route::put('/kriteria/{id}', [KriteriaController::class, 'update'])->name('admin.kriteria.update');
    Route::delete('/kriteria/{id}', [KriteriaController::class, 'destroy'])->name('admin.kriteria.destroy');
    Route::post('/kriteria/batch', [KriteriaController::class, 'updateBatch'])->name('admin.kriteria.batch');

    Route::get('/faq', [FaqController::class, 'index'])->name('admin.faq.index');
    Route::post('/faq', [FaqController::class, 'store'])->name('admin.faq.store');
    Route::put('/faq/{id}', [FaqController::class, 'update'])->name('admin.faq.update');
    Route::delete('/faq/{id}', [FaqController::class, 'destroy'])->name('admin.faq.destroy');

    Route::get('/profile/data', [AdminController::class, 'getProfileData'])->name('admin.profile.data');
    Route::match(['put', 'post'], '/profile', [AdminController::class, 'updateProfile'])->name('admin.profile.update');
    Route::match(['put', 'post'], '/password', [AdminController::class, 'updatePassword'])->name('admin.password.update');
});
