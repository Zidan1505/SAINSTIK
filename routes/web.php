<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CreateController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\InfoKosController;
use App\Models\Kost;
use App\Models\Post;
use App\Models\KostImage;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

# ----------------- Halaman Utama -----------------
Route::view('/', 'home', ['title' => 'Homepage']);
Route::view('/about', 'about', [
    'nama' => 'Antonius Bagas',
    'email' => '222212509@stis.ac.id'
]);
Route::view('/info-kontrakan', 'info-kontrakan', [
    'nama' => 'Antonius Bagas',
    'title' => 'Info Kontrakan'
]);
Route::view('/sekitar', 'sekitar', [
    'nama' => 'Antonius Bagas',
    'title' => 'Sekitar Kampus'
]);

# ----------------- Blog -----------------
Route::get('/blog', fn() => view('blog', [
    'title' => 'Blog',
    'posts' => Post::all()
]));
Route::get('/blog/{post:slug}', fn(Post $post) => view('post', [
    'title' => 'Single Post',
    'post' => $post
]));

# ----------------- Kost -----------------
Route::resource('info-kos', InfoKosController::class)->only(['index']);
Route::resource('info-kos', InfoKosController::class)
    ->except(['index'])
    ->middleware(['auth','role:1']);

Route::get('/detail-kos', fn() => view('detail-k', ['title' => 'Detail Kos']));
Route::get('/detail-kos/{kost:slug}', fn(Kost $kost) => view('detail-k', [
    'kost' => $kost,
    'kostIMG' => KostImage::where('kost_id', $kost->id)->get(),
]));
Route::delete('/detail-kos/{kost:slug}', [CreateController::class, 'destroy'])
    ->middleware('auth');

# ----------------- Bookmark -----------------
Route::post('/bookmark/{kost}', [BookmarkController::class, 'toggle'])
    ->middleware('auth')
    ->name('bookmark.toggle');


# ----------------- Create (Tambah Data) -----------------
Route::get('/create', [CreateController::class, 'index'])
    ->name('create')
    ->middleware(['auth', 'role:1']);
Route::get('/create/checkSlug', [CreateController::class, 'checkSlug'])->middleware(['auth','role:1']);

# ----------------- Authentication -----------------
Route::middleware('guest')->group(function () {
    Route::get('/login', fn() => view('login', ['title' => 'Login Page']));
    Route::post('/login', [LoginController::class, 'cek']);
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth');
Route::get('/register', [RegisterController::class, 'create'])->name('register')->middleware('guest');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
Route::post('register/verify', [RegisterController::class, 'verify'])->name('verify');

# ----------------- Foto (Storage) -----------------
Route::get('/storage/foto/{filename}', [PhotoController::class, 'show']);

# ----------------- Peta -----------------
Route::get('/peta', [PlaceController::class, 'index'])->name('places.index');   // halaman peta utama
Route::get('/peta/create', [PlaceController::class, 'create'])->middleware('auth', 'role:1')->name('places.create'); // form tambah lokasi
Route::post('/peta', [PlaceController::class, 'store'])->middleware('auth', 'role:1')->name('places.store');  // simpan lokasi baru


