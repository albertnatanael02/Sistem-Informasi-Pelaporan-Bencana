use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PengumumanController;
use App\Http\Controllers\Public\RiwayatKasusController;
use App\Http\Controllers\Auth\LoginController;

// Homepage dapat diakses tanpa login
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Halaman publik
Route::get('/pengumuman', [PengumumanController::class, 'index'])
    ->name('pengumuman.index');

Route::get('/riwayat-kasus', [RiwayatKasusController::class, 'index'])
    ->name('riwayat.index');

// Login
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');
    