<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return  new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets',function (Blueprint $t) {
            $t->string('category')->default('Other');
            $t->string('attachment')->nullable();
            $t->unsignedTinyInterger('rating')->nullable();
            $t->timestamp('due_at')->nullable();
        });

        Schema::create('ticket_logs',function (Blueprint $t) {
            $t->id();
            $t->foreignId('ticket_id')->constrained()->cascadeOnDelete();
            $t->string('entry');
            $t->timestamps();
        });

        Schema::create('solutions',function(Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->text('steps');
            $t->timestamps();
        });
    }
};