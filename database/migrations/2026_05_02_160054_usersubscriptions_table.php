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
        Schema::create('usersubscriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('userId');
            $table->unsignedBigInteger('streamAppId');
            $table->boolean('activeAccount')->default(false);
            $table->timestamp('activeAccountActiveDate')->nullable();
            $table->boolean('activeSubscription')->default(false);
            $table->timestamp('activeSubscriptionActiveDate')->nullable();
            $table->timestamps();

            $table->foreign('userId')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('streamAppId')->references('id')->on('streamapps')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usersubscriptions');
    }
};
