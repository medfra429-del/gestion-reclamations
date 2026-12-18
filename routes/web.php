<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
Route::get('/',fn()=>redirect()->route('dashboard'));
Route::middleware('guest')->group(function(){Route::get('/login',[AuthController::class,'login'])->name('login');Route::post('/login',[AuthController::class,'authenticate'])->name('login.post');Route::get('/register',[AuthController::class,'register'])->name('register');Route::post('/register',[AuthController::class,'store'])->name('register.post');});
Route::middleware('auth')->group(function(){
 Route::post('/logout',[AuthController::class,'logout'])->name('logout');
 Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
 Route::resource('complaints',ComplaintController::class);
 Route::patch('/complaints/{complaint}/status',[ComplaintController::class,'status'])->name('complaints.status');
 Route::get('/profile',[ProfileController::class,'edit'])->name('profile');Route::put('/profile',[ProfileController::class,'update'])->name('profile.update');
 Route::get('/admin/users',[AdminController::class,'users'])->name('admin.users');Route::patch('/admin/users/{user}/role',[AdminController::class,'promote'])->name('admin.users.role');Route::get('/admin/statistics',[AdminController::class,'statistics'])->name('admin.statistics');
});
