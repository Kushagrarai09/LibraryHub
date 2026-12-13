<?php
namespace App\Http\Controllers;
use App\Models\{Book,Loan,User}; use Illuminate\Http\Request; use Illuminate\Support\Facades\DB;
class LoanController {
 public function mine(Request $r){$loans=$r->user()->loans()->with('book')->latest()->paginate(10);return view('member.loans',compact('loans'));}
 public function index(){ $loans=Loan::with(['user','book'])->latest()->paginate(20);$members=User::where('role','member')->orderBy('name')->get();$books=Book::available()->orderBy('title')->get();return view('librarian.loans',compact('loans','members','books')); }
 public function issue(Request $r){$d=$r->validate(['user_id'=>'required|exists:users,id','book_id'=>'required|exists:books,id','days'=>'required|integer|min:1|max:60']);DB::transaction(function()use($d){$book=Book::whereKey($d['book_id'])->lockForUpdate()->firstOrFail();if(!$book->is_active||$book->available_copies<1)throw \Illuminate\Validation\ValidationException::withMessages(['book_id'=>'No copies are currently available.']);$book->decrement('available_copies');Loan::create(['user_id'=>$d['user_id'],'book_id'=>$book->id,'issued_at'=>now()->toDateString(),'due_at'=>now()->addDays($d['days'])->toDateString(),'status'=>'borrowed','fine_amount'=>0]);});return back()->with('success','Book issued successfully.');}
 public function returnBook(Loan $loan){DB::transaction(function()use($loan){$loan=Loan::whereKey($loan->id)->lockForUpdate()->firstOrFail();if($loan->returned_at)return;$loan->update(['returned_at'=>today(),'status'=>'returned','fine_amount'=>max(0,today()->diffInDays($loan->due_at,false)*-1)*5]);$loan->book()->increment('available_copies');});return back()->with('success','Book returned. Fine calculated at ₹5 per overdue day.');}
}
