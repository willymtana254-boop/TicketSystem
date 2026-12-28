<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $t) {
            $t->id(); $t->string('name')->unique(); $t->timestamps();
        });
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('staff'); // admin, officer, staff
            $t->foreignId('department_id')->nullable()->constrained();
        });
        Schema::create('rotations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained();
            $t->foreignId('department_id')->constrained();
            $t->date('starts_on'); $t->date('ends_on'); $t->timestamps();
            $t->unique(['user_id', 'starts_on']);
        });
        Schema::create('tickets', function (Blueprint $t) {
            $t->id();
            $t->string('title'); $t->text('description');
            $t->string('priority')->default('medium');
            $t->string('status')->default('open');
            $t->foreignId('department_id')->constrained();
            $t->foreignId('requester_id')->constrained('users');
            $t->foreignId('officer_id')->nullable()->constrained('users');
            $t->timestamp('resolved_at')->nullable(); $t->timestamps();
        });
        Schema::create('ticket_comments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('ticket_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained();
            $t->text('body'); $t->timestamps();
        });
    }
};