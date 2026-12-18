<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration {public function up():void{Schema::create('complaints',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->string('city');$t->string('subject');$t->text('description');$t->string('status')->default('Nouvelle');$t->text('admin_note')->nullable();$t->timestamps();});}public function down():void{Schema::dropIfExists('complaints');}};
