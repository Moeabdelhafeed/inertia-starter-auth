<?php




use App\Http\Controllers\User\Auth\AuthController;
use App\Http\Controllers\User\Home\HomeController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;


Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'Logout'])->name('logout.post');
    Route::get('/', [HomeController::class, 'HomeView'])->name('home');

});

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'LoginView'])->name('login');
    Route::post('/login', [AuthController::class, 'Login'])->name('login.post');


    Route::get('/register', [AuthController::class, 'RegisterView'])->name('register');
    Route::post('/register', [AuthController::class, 'Register'])->name('register.post');

});


