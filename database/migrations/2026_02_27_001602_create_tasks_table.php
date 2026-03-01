<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title');
            $table->text('description');// text car une description peut être longue
            $table->date('due_date');
            
            //Pour le statut
            $table->enum('status',['todo','in_progress','done'])->default('todo');

            //Clé etrangère 'created_by' qui pointe vers la table 'members'
            $table->uuid('created_by');
            $table->foreign('created_by')->references('id')->on('members')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
