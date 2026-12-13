<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,BookController,LoanController,ReservationController,DashboardController};
Route::get('/', [BookController::class,'index'])->name('home');
Route::get('/books/{book}', [BookController::class,'show'])->name('books.show');
Route::get('/login',[AuthController::class,'showLogin'])->name('login');
Route::post('/login',[AuthController::class,'login'])->name('login.post');
Route::get('/register',[AuthController::class,'showRegister'])->name('register');
Route::post('/register',[AuthController::class,'register'])->name('register.post');
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function(){
 Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
 Route::post('/books/{book}/reserve',[ReservationController::class,'store'])->name('reservations.store');
 Route::get('/my-loans',[LoanController::class,'mine'])->name('loans.mine');
 Route::get('/my-reservations',[ReservationController::class,'mine'])->name('reservations.mine');
});
Route::middleware(['auth','role:librarian,admin'])->prefix('librarian')->name('librarian.')->group(function(){
 Route::resource('books',BookController::class)->except(['index','show']);
 Route::get('/loans',[LoanController::class,'index'])->name('loans.index');
 Route::post('/loans/issue',[LoanController::class,'issue'])->name('loans.issue');
 Route::post('/loans/{loan}/return',[LoanController::class,'returnBook'])->name('loans.return');
 Route::get('/reservations',[ReservationController::class,'index'])->name('reservations.index');
 Route::post('/reservations/{reservation}/approve',[ReservationController::class,'approve'])->name('reservations.approve');
 Route::post('/reservations/{reservation}/reject',[ReservationController::class,'reject'])->name('reservations.reject');
});
