<?php

namespace App\Http\Controllers;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users',function (Blueprint $t) {
            $t->date('on_leave_until')->nullable();
            $t->string('phone')->nullable();
        });

        Schema::table('tickets',function (Blueprint $t) {
            $t->string('asset_tag')->nullable();
            $t->timestamp('waiting_since')->nullable();
            $t->timestamp('confirmed_at')->nullable();
        });

        Schema::create('handover_notes',function (Blueprint $t) {
            $t->id();
            $t->foreignId('department_id')->constrained();
            $t->foreignId('user_id')->constrained();
            $t->text('body');
            $t->timestamps();
        });
    }
};