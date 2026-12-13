<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo,HasMany};
class Book extends Model { protected $fillable=['category_id','title','author','isbn','description','published_year','publisher','cover_path','total_copies','available_copies','is_active']; protected function casts():array{return ['is_active'=>'boolean'];} public function category():BelongsTo{return $this->belongsTo(Category::class);} public function loans():HasMany{return $this->hasMany(Loan::class);} public function reservations():HasMany{return $this->hasMany(Reservation::class);} public function scopeAvailable($q){return $q->where('is_active',true)->where('available_copies','>',0);} }
