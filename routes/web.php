<?php

use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\u\LoginController;
use \App\Http\Controllers\u\HomeController;
use \App\Http\Controllers\u\AboutUsController;
use \App\Http\Controllers\u\WritingController;
use \App\Http\Controllers\u\ContactUsController;
use \App\Http\Controllers\u\PageController;
use \App\Http\Controllers\u\GalleryController;
use \App\Http\Controllers\u\UnduhanController;
use \App\Http\Controllers\u\LayananController;

use \App\Http\Controllers\a\RoleController;
use \App\Http\Controllers\a\PermissionController;

use \App\Http\Controllers\a\TestimoniController;
use \App\Http\Controllers\a\WritingsController;
use \App\Http\Controllers\a\PageStaticController;
use \App\Http\Controllers\a\GalleriesController;
use \App\Http\Controllers\a\UnduhansController;
use \App\Http\Controllers\a\InboxController;
use \App\Http\Controllers\a\BannersController;
use \App\Http\Controllers\a\LinksController;
use \App\Http\Controllers\a\YoutubesController;

use \App\Http\Controllers\a\AdminLoginController;
use \App\Http\Controllers\a\DashboardController;
use \App\Http\Controllers\a\SettingController;
use \App\Http\Controllers\a\UserController;

use \App\Http\Controllers\m\AccountController;
use \App\Http\Controllers\m\DataController;

Route::get('login', [AdminLoginController::class, 'index'])->name('login');
Route::get('web-mng', [AdminLoginController::class, 'index'])->name('admin');
Route::get('web-mng/reload-captcha', [AdminLoginController::class, 'reload_captcha'])->name('admin.reload_captcha');
Route::get('login/reload-captcha', [AdminLoginController::class, 'reload_captcha'])->name('login.reload_captcha');
Route::post('web-mng/authenticate', [AdminLoginController::class, 'authenticate'])->name('admin.authenticate');
Route::get('web-mng/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');


Route::get('email/verify', [LoginController::class, 'show'])->name('verification.notice');
Route::get('email/verify/{id}/{hash}', [LoginController::class, 'verify_email'])->name('verification.verify');
Route::post('email/resend', [LoginController::class, 'resend'])->name('verification.resend');
Route::post('forgot-password', [LoginController::class, 'resend'])->name('login.forgot_password');
 
Route::get('logout', [AdminLoginController::class, 'logout'])->name('login.logout');

Route::get('forgot-password', [AdminLoginController::class, 'forgot_password'])->name('login.forgot_password')->middleware('guest');
Route::post('forgot-password', [AdminLoginController::class, 'forgot_password_email'])->name('login.forgot_password_email')->middleware('guest');
Route::get('reset-password/{token}', [AdminLoginController::class, 'reset_password'])->name('password.reset')->middleware('guest');
Route::post('reset-password', [AdminLoginController::class, 'reset_password_update'])->name('password.update')->middleware('guest');

Route::group(['middleware' => ['auth']], function () {

     //Data

    Route::prefix('data')->group(function () {
        Route::get('search-peserta', [DataController::class, 'search_peserta'])->name('data.search_peserta');
        Route::get('logbook', [DataController::class, 'logbook'])->name('data.logbook');
    });
    //End Data

    // Inbox
    Route::get('inbox/get-inbox', [InboxController::class, 'get_inbox'])->name('inbox.get_inbox');
    Route::get('inbox/get-data', [InboxController::class, 'get_data'])->name('inbox.get_data');
    Route::resource('inbox', InboxController::class)->except([
        'show','edit','create','update'
    ]);
    // End Inbox

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('dashboard/visitor-chart-data', [DashboardController::class, 'chartData']);
    Route::get('dashboard/top-pages', [DashboardController::class, 'topPages']);
    Route::get('dashboard/device-stats', [DashboardController::class, 'deviceStats']);
    
    
    // Banners
    Route::get('banners/get-banners', [BannersController::class, 'get_banners'])->name('banners.get_banners');
    Route::get('banners/get-data', [BannersController::class, 'get_data'])->name('banners.get_data');
    Route::resource('banners', BannersController::class)->except([
        'show','edit','create','update'
    ]);
    // End Banners
    

    // Links
    Route::get('links/get-links', [LinksController::class, 'get_links'])->name('links.get_links');
    Route::get('links/get-data', [LinksController::class, 'get_data'])->name('links.get_data');
    Route::resource('links', LinksController::class)->except([
        'show','edit','create','update'
    ]);
    // End Links

    // Youtubes
    Route::get('youtubes/get-youtubes', [YoutubesController::class, 'get_youtubes'])->name('youtubes.get_youtubes');
    Route::get('youtubes/get-data', [YoutubesController::class, 'get_data'])->name('youtubes.get_data');
    Route::resource('youtubes', YoutubesController::class)->except([
        'show','edit','create','update'
    ]);
    // End Youtubes
    
    // Testimoni
    Route::get('testimoni/get-testimoni', [TestimoniController::class, 'get_testimoni'])->name('testimoni.get_testimoni');
    Route::get('testimoni/get-data', [TestimoniController::class, 'get_data'])->name('testimoni.get_data');
    Route::resource('testimoni', TestimoniController::class)->except([
        'show','edit','create','update'
    ]);
    // End Testimoni

    // Permission
    Route::get('permissions/get-permissions', [PermissionController::class, 'get_permissions'])->name('permissions.get_permissions');
    Route::get('permissions/get-data', [PermissionController::class, 'get_data'])->name('permissions.get_data');
    Route::resource('permissions', PermissionController::class)->except([
        'show','edit','create','update'
    ]);
    // End Permission

    // Role
    Route::get('roles/get-roles', [RoleController::class, 'get_roles'])->name('roles.get_roles');
    Route::resource('roles', RoleController::class);
    // End Role

    
    // Writings
    Route::get('writings/get-writings', [WritingsController::class, 'get_writings'])->name('writings.get_writings');
    Route::resource('writings', WritingsController::class)->except([
        'show'
    ]);
    // End Writings
    
    // PageStatic
    Route::get('page-static/get-page-static', [PageStaticController::class, 'get_page_static'])->name('page-static.get_page_static');
    Route::resource('page-static', PageStaticController::class)->except([
        'show'
    ]);
    // End PageStatic


    // Galleries
    Route::post('albums/store', [GalleriesController::class, 'storeAlbum'])->name('albums.store');
    Route::delete('albums/{id}', [GalleriesController::class, 'deleteAlbum'])->name('albums.delete');
    Route::get('/albums/{id}/edit', [GalleriesController::class, 'editAlbum'])->name('albums.edit');
    Route::get('/albums/{id}/images', [GalleriesController::class, 'getAlbumImages'])->name('albums.images');
    Route::post('/albums/images/delete-selected', [GalleriesController::class, 'deleteSelectedImages']);
    Route::get('galleries/get-galleries', [GalleriesController::class, 'get_galleries'])->name('galleries.get_galleries');
    Route::post('/galleries/upload', [GalleriesController::class, 'uploadGallery'])->name('galleries.upload');
    Route::post('/galleries/update', [GalleriesController::class, 'updateGallery'])->name('galleries.update');
    Route::resource('galleries', GalleriesController::class)->except([
        'show','update'
    ]);
    // End Galleries

    // Unduhan
    Route::get('unduhans/get-unduhans', [UnduhansController::class, 'get_unduhans'])->name('unduhans.get_unduhans');
    Route::get('unduhans/get-data', [UnduhansController::class, 'get_data'])->name('unduhans.get_data');
    Route::post('unduhans/table/store', [UnduhansController::class, 'storeTable'])->name('unduhans.table.store');
    Route::get('unduhans/table/get_data', [UnduhansController::class, 'get_dataTable'])->name('unduhans.table.get_data');
    Route::delete('unduhans/table/{id}', [UnduhansController::class, 'destroyTable'])->name('unduhans.table.destroy');
    Route::post('unduhans/row/store', [UnduhansController::class, 'storeRow'])->name('unduhans.row.store');
    Route::get('unduhans/row/get_data', [UnduhansController::class, 'get_dataRow'])->name('unduhans.row.get_data');
    Route::delete('unduhans/row/{id}', [UnduhansController::class, 'destroyRow'])->name('unduhans.row.destroy');
    Route::resource('unduhans', UnduhansController::class);
    // End Unduhan

    // Users
    Route::get('users/get-users', [UserController::class, 'get_users'])->name('users.get_users');
    Route::resource('users', UserController::class)->except([
        'show'
    ]);
    // End Users


    Route::get('setting', [SettingController::class, 'index'])->name('setting.index');
    Route::post('setting/update', [SettingController::class, 'update'])->name('setting.update');


    Route::get('account', [AccountController::class, 'index'])->name('account');
    Route::post('account', [AccountController::class, 'update'])->name('account.update');
});

Route::group(['middleware' => ['visitor']], function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('info/{any}', [WritingController::class, 'index'])->name('writing');
    Route::get('info/detail/{any}', [WritingController::class, 'detail'])->name('writing.detail');
    Route::get('load-more-info', [WritingController::class, 'loadMore'])->name('writing.load_more');
    Route::get('unduhan', [UnduhanController::class, 'index'])->name('unduhan');
    Route::get('gallery', [GalleryController::class, 'index'])->name('gallery');
    Route::get('gallery/show/{id}', [GalleryController::class, 'show'])->name('gallery.show');
    Route::get('layanan', [LayananController::class, 'index'])->name('layanan');
    Route::get('kontak-kami', [ContactUsController::class, 'index'])->name('contact-us');
    Route::get('/{slug}', [PageController::class, 'index'])->name('home');
});

Route::post('kontak-kami/store', [ContactUsController::class, 'store'])->name('contact-us.store');



