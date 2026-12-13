<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Reservation extends Model { protected $fillable=['user_id','book_id','status','requested_at','decided_at']; protected function casts():array{return ['requested_at'=>'datetime','decided_at'=>'datetime'];} public function user():BelongsTo{return $this->belongsTo(User::class);} public function book():BelongsTo{return $this->belongsTo(Book::class);} }
