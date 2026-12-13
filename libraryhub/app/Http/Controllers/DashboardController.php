<?php
namespace App\Http\Controllers;
use App\Models\{Book,Loan,Reservation}; use Illuminate\Http\Request;
class DashboardController extends Controller { public function index(Request $r){$user=$r->user();$loans=$user->role==='member'?$user->loans()->with('book')->latest()->take(5)->get():Loan::with(['user','book'])->latest()->take(8)->get();$stats=['books'=>Book::count(),'available'=>Book::sum('available_copies'),'loans'=>Loan::whereNull('returned_at')->count(),'reservations'=>Reservation::where('status','pending')->count()];return view('dashboard',compact('loans','stats'));} }
