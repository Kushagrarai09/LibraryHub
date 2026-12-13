<?php
use Illuminate\Support\Facades\Route;
use App\Models\Book;
Route::get('/books', function(){ return Book::with('category')->where('is_active',true)->paginate(15); });
Route::get('/books/{book}', function(Book $book){ return $book->load('category'); });
