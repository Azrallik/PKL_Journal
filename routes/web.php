
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ActivityController;
use App\Models\ActivityPhoto;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');


/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

});


/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function (Request $request) {

    $user = $request->user();

    $totalActivities = $user->activities()->count();

    $totalPhotos = ActivityPhoto::whereHas('activity', function ($query) use ($user) {
        $query->where('user_id', $user->id);
    })->count();

    $activities = $user->activities()
        ->with('photos')
        ->latest('activity_date')
        ->latest('id')
        ->take(5)
        ->get();

    return view('dashboard.index', [
        'totalActivities' => $totalActivities,
        'totalPhotos' => $totalPhotos,
        'activities' => $activities,
    ]);

})->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | Activity Management
    |--------------------------------------------------------------------------
    */

    Route::prefix('dashboard/activities')
        ->name('activities.')
        ->controller(ActivityController::class)
        ->group(function () {

            // Daftar aktivitas dengan pagination.
            Route::get('/', 'index')
                ->name('index');

            // Form tambah aktivitas.
            Route::get('/create', 'create')
                ->name('create');

            // Simpan aktivitas baru.
            Route::post('/', 'store')
                ->name('store');

            // Detail aktivitas.
            Route::get('/{activity}', 'show')
                ->whereNumber('activity')
                ->name('show');

        });


    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
