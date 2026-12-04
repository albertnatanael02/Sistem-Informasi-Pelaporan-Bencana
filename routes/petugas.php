use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Petugas\DashboardController;

Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

    });