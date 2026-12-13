<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Loan extends Model { protected $fillable=['user_id','book_id','issued_at','due_at','returned_at','fine_amount','status']; protected function casts():array{return ['issued_at'=>'date','due_at'=>'date','returned_at'=>'date','fine_amount'=>'decimal:2'];} public function user():BelongsTo{return $this->belongsTo(User::class);} public function book():BelongsTo{return $this->belongsTo(Book::class);} public function getIsOverdueAttribute():bool{return !$this->returned_at && $this->due_at->isPast();} }
