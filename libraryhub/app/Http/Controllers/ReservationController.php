<?php
namespace App\Http\Controllers;
use App\Models\{Book,Reservation}; use Illuminate\Http\Request;
class ReservationController {
 public function store(Request $r,Book $book){abort_unless($book->is_active,404);$existing=Reservation::where('user_id',$r->user()->id)->where('book_id',$book->id)->whereIn('status',['pending','approved'])->exists();if($existing)return back()->with('success','You already have an active reservation.');Reservation::create(['user_id'=>$r->user()->id,'book_id'=>$book->id,'status'=>'pending','requested_at'=>now()]);return back()->with('success','Reservation request submitted.');}
 public function mine(Request $r){$reservations=$r->user()->reservations()->with('book')->latest()->paginate(10);return view('member.reservations',compact('reservations'));}
 public function index(){$reservations=Reservation::with(['user','book'])->latest()->paginate(20);return view('librarian.reservations',compact('reservations'));}
 public function approve(Reservation $reservation){if($reservation->status!=='pending')return back();$reservation->update(['status'=>'approved','decided_at'=>now()]);return back()->with('success','Reservation approved.');}
 public function reject(Reservation $reservation){if($reservation->status!=='pending')return back();$reservation->update(['status'=>'rejected','decided_at'=>now()]);return back()->with('success','Reservation rejected.');}
}
