<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('body');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->json('tags');
            $table->timestamp('expires_at');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['user_id', 'expires_at']);
            $table->index('expires_at');
        });

        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->text('body');
            $table->foreignId('post_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['post_id', 'user_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('comments');
        Schema::dropIfExists('posts');
    }
};