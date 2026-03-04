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
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('subject');
            $table->text('body');
            $table->string('ip_address', 45)->nullable();   // IPv4 or IPv6
            $table->string('user_agent')->nullable();        // browser info
            $table->boolean('read')->default(false);         // read / unread
            $table->timestamp('read_at')->nullable();        // when was it read
            $table->string('status')->default('new');        // new | in_progress | resolved | archived
            $table->text('admin_note')->nullable();          // internal note from admin
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
};
