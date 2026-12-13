<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration {public function up():void{Schema::create('reservations',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->foreignId('book_id')->constrained()->cascadeOnDelete();$t->string('status')->default('pending');$t->timestamp('requested_at');$t->timestamp('decided_at')->nullable();$t->timestamps();});}public function down():void{Schema::dropIfExists('reservations');}};
