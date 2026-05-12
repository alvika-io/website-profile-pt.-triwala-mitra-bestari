<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MultipagesController;
use App\Http\Controllers\OnePageController;
use App\Http\Controllers\Admin\DashboardNewController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\PengalamanController;
use App\Http\Controllers\Admin\LogoController;
use App\Http\Controllers\Admin\GaleriVideoController;
use App\Http\Controllers\Admin\GaleriFotoController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\Admin\AssociateExpertController;
use App\Http\Controllers\Admin\PerizinanController;
use App\Http\Controllers\Admin\AdminController; 
use App\Http\Controllers\Admin\KategoriBeritaController; 
use App\Http\Controllers\Admin\AlbumController;
use App\Http\Controllers\Admin\LowonganPekerjaanController; 
use App\Http\Controllers\Admin\KerjaSamaProgramController;
use App\Http\Controllers\Admin\DataPelatihanController; 
use App\Http\Controllers\Admin\PamfletController; 
use Illuminate\Support\Facades\Auth;
use Mews\Captcha\CaptchaController;
use App\Http\Controllers\Layanan\KonsultanPerencanaanManajemenController;
use App\Http\Controllers\Layanan\SamplingLaboratoraryController;
use App\Http\Controllers\Layanan\LegalConstructionController;
use App\Http\Controllers\Layanan\InformasiTeknologiController;
use App\Http\Controllers\Layanan\ResearchTrainingCenterController;
use App\Http\Controllers\Layanan\KonsultanLingkunganController;
use App\Http\Controllers\PeraturanController;
use App\Http\Controllers\Karir\BisnisTriwalaController;
use App\Http\Controllers\Karir\LowonganKerjaController;
use App\Http\Controllers\Karir\MagangController;
use App\Http\Controllers\Csr\BeasiswaPenelitianController;
use App\Http\Controllers\Csr\BeasiswaBagiAnakPetaniController;
use App\Http\Controllers\Csr\CharityController;
use App\Http\Controllers\About\ProfilesController;
use App\Http\Controllers\About\ExpertsController;
use App\Http\Controllers\About\AssociateExpertsController;
use App\Http\Controllers\About\StrukturOrganisasiController;
use App\Http\Controllers\About\PengalamanPerusahaanController;
use App\Http\Controllers\About\KerjaSamaKegiatanController;
use App\Http\Controllers\About\PelatihanController;
use App\Http\Controllers\About\KlienController;
use App\Http\Controllers\About\FotoController;
use App\Http\Controllers\About\VideoController;
use App\Http\Controllers\About\UserPerizinanController;
use App\Http\Controllers\ContakController;
use App\Http\Controllers\ContactController;

Route::get('captcha/{config?}', [CaptchaController::class, 'getCaptcha'])->name('captcha');

Route::get('/', [MultipagesController::class, 'index_five'])->name('index');

Route::get('admin/dashboard', function () {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return view('admin-dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/admin/dashboard-new', [DashboardNewController::class, 'index'])
    ->middleware(['auth'])
    ->name('admin.dashboard.new');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::resource('berita', BeritaController::class);
    Route::resource('layanans', LayananController::class);
    Route::resource('kegiatan', KegiatanController::class);
    Route::resource('slider', SliderController::class);

    Route::resource('pengalaman', PengalamanController::class);
    Route::get('pengalaman/image/delete/{id}', [PengalamanController::class, 'deleteImage'])
        ->name('pengalaman.image.delete');

    Route::resource('lowongan-pekerjaan', LowonganPekerjaanController::class);

    Route::resource('logos', LogoController::class)->names('admin.logos');

    Route::resource('galeri_video', GaleriVideoController::class);
    Route::resource('galeri_foto', GaleriFotoController::class);
    Route::resource('team-members', TeamMemberController::class);
    Route::resource('associate-experts', AssociateExpertController::class);
    Route::resource('perizinan', PerizinanController::class);
    Route::resource('admins', AdminController::class)->names('admin.admins');
    Route::resource('kerjasamaprograms', KerjaSamaProgramController::class);

    Route::resource('kategori-berita', KategoriBeritaController::class, ['as' => 'admin'])
         ->parameters(['kategori-berita' => 'kategori']);

    Route::resource('albums', AlbumController::class);
    Route::resource('data_pelatihans', DataPelatihanController::class);

    // ✅ CRUD untuk Pamflet Pelatihan (dengan nama route admin.pamflets.*)
    Route::resource('pamflets', PamfletController::class)->names('admin.pamflets');
});

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

Route::get('/hubungi-kami', function () {
    return view('contact');
})->name('contact.page');

Route::post('/hubungi-kami', [ContactController::class, 'send'])->name('contact.send');












Route::get('/layanan/konsultan-lingkungan', [KonsultanLingkunganController::class, 'index'])
    ->name('layanan.konsultan-lingkungan');
Route::get('/layanan/konsultan-perencanaan', [KonsultanPerencanaanManajemenController::class, 'index'])->name('layanan.konsultan-perencanaan');
Route::get('/layanan/sampling-laboratorary', [SamplingLaboratoraryController::class, 'index'])->name('layanan.sampling-laboratorary');
Route::get('/layanan/legal-construction', [LegalConstructionController::class, 'index'])->name('layanan.legal-construction');
Route::get('/layanan/informasi-teknologi', [InformasiTeknologiController::class, 'index'])->name('layanan.informasi-teknologi');
Route::get('/layanan/research-training', [ResearchTrainingCenterController::class, 'index'])->name('layanan.research-training');


Route::get('/peraturan', [PeraturanController::class, 'index'])->name('peraturan');

Route::get('/karir/bisnis-triwala', [BisnisTriwalaController::class, 'index'])->name('karir.bisnis-triwala');
Route::get('/karir/lowongan-kerja', [LowonganKerjaController::class, 'index'])->name('karir.lowongan-kerja');
Route::get('/karir/magang', [MagangController::class, 'index'])->name('karir.magang');


Route::get('/csr/beasiswa-penelitian', [BeasiswaPenelitianController::class, 'index'])->name('csr.beasiswa-penelitian');
Route::get('/csr/beasiswa-anak-petani', [BeasiswaBagiAnakPetaniController::class, 'index'])->name('csr.beasiswa-anak-petani');
Route::get('/csr/charity', [CharityController::class, 'index'])->name('csr.charity');


Route::get('/about/profiles', [ProfilesController::class, 'index'])->name('about.profiles');
Route::get('/about/experts', [ExpertsController::class, 'index'])->name('about.experts');
Route::get('/about/associate-experts', [AssociateExpertsController::class, 'index'])->name('about.associate-experts');
// Route::get('/about/perizinan', [PerizinanController::class, 'index'])->name('about.perizinan');
Route::get('/about/struktur-organisasi', [StrukturOrganisasiController::class, 'index'])->name('about.struktur-organisasi');
Route::get('/about/pengalaman-perusahaan', [PengalamanPerusahaanController::class, 'index'])->name('about.pengalaman-perusahaan');
Route::get('/about/kerja-sama-kegiatan', [KerjaSamaKegiatanController::class, 'index'])->name('about.kerja-sama-kegiatan');
Route::get('/about/pelatihan', [PelatihanController::class, 'index'])->name('about.pelatihan');
Route::get('/about/klien', [KlienController::class, 'index'])->name('about.klien');
Route::get('/about/foto', [FotoController::class, 'index'])->name('about.foto');

// detail album
Route::get('/about/albums/{album}', [FotoController::class, 'show'])->name('about.albums.show');

Route::get('/about/video', [VideoController::class, 'index'])->name('about.video');

Route::get('/about/user-perizinan', [UserPerizinanController::class, 'index'])->name('about.user-perizinan');


Route::get('/contak', [ContakController::class, 'index'])->name('contak');







// ✅ Langsung arahkan halaman utama ke index-five
Route::get('/', [MultipagesController::class, 'index_five'])->name('index');

Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/service', [HomeController::class, 'service'])->name('service');
Route::get('/service-details', [HomeController::class, 'service_details'])->name('service-details');
Route::get('/blog', [HomeController::class, 'blog'])->name('blog');
Route::get('/blog-col-1', [HomeController::class, 'blog_col_1'])->name('blog-col-1');
Route::get('/blog-col-2', [HomeController::class, 'blog_col_2'])->name('blog-col-2');
Route::get('/blog-details', [HomeController::class, 'blog_details'])->name('blog-details');
Route::get('/blog-details-2', [HomeController::class, 'blog_details_2'])->name('blog-details-2');
Route::get('/team-1', [HomeController::class, 'team_1'])->name('team-1');
Route::get('/team-2', [HomeController::class, 'team_2'])->name('team-2');
Route::get('/team-details', [HomeController::class, 'team_details'])->name('team-details');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Pages
Route::prefix('pages/')->group(function () {
    Route::controller(PagesController::class)->group(function () {
        Route::get('appoinment','appoinment')->name('appoinment');
        Route::get('faq','faq')->name('faq');
        Route::get('notFound','notFound')->name('notFound');
        Route::get('pricing','pricing')->name('pricing');
        Route::get('project-mesonary-v2','project_mesonary_v2')->name('project-mesonary-v2');
        Route::get('project-mesonary','project_mesonary')->name('project-mesonary');
        Route::get('project-slider','project_slider')->name('project-slider');
        Route::get('project','project')->name('project');
        Route::get('projects-details-2','projects_details_2')->name('projects-details-2');
        Route::get('projects-details','projects_details')->name('projects-details');
        Route::get('team-2','team_2')->name('team-2');
        Route::get('team-details','team_details')->name('team-details');
        Route::get('team','team')->name('team');
    });
});

// OnePage
Route::prefix('onepage/')->group(function () {
    Route::controller(OnePageController::class)->group(function () {
        Route::get('onepage-one','onePage_one')->name('onepage-one');
        Route::get('onepage-two','onePage_two')->name('onepage-two');
        Route::get('onepage-three','onePage_three')->name('onepage-three');
        Route::get('onepage-four','onePage_four')->name('onepage-four');
        Route::get('onepage-five','onePage_five')->name('onepage-five');
        Route::get('onepage-six','onePage_six')->name('onepage-six');
        Route::get('onepage-seven','onePage_seven')->name('onepage-seven');
        Route::get('onepage-eight','onePage_eight')->name('onepage-eight');
    });
});

// Multipages
Route::prefix('multipages/')->group(function () {
    Route::controller(MultipagesController::class)->group(function () {
        Route::get('index-two','index_two')->name('index-two');
        Route::get('index-three','index_three')->name('index-three');
        Route::get('index-four','index_four')->name('index-four');
        Route::get('index-five','index_five')->name('index-five');
        Route::get('index-six','index_six')->name('index-six');
        Route::get('index-seven','index_seven')->name('index-seven');
        Route::get('index-eight','index_eight')->name('index-eight');
    });
});
Route::get('/berita/{slug}', [HomeController::class, 'blog_details'])->name('blog.details');

Route::get('/berita/kategori/{slug}', [HomeController::class, 'byCategory'])->name('berita.kategori');


require __DIR__.'/auth.php';
