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
        Schema::create('installments', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->unsignedBigInteger('brand_id')->nullable(true);
            $table->string('cars')->isNotEmpty();
            $table->string('description')->nullable(true);
            $table->integer('price')->isNotEmpty();
            $table->timestamps();
        });


        Schema::create('installment_apply_societies', function (Blueprint $table) {
            $table->bigInteger('id')->isNotEmpty();
            $table->primary('id');
            $table->string('notes')->nullable(true);
            $table->unsignedBigInteger('available_month_id')->nullable(true);
            $table->date('date')->isNotEmpty();
            $table->unsignedBigInteger('society_id')->isNotEmpty();
            $table->unsignedBigInteger('installment_id')->nullable(true);
        });

        Schema::create('installment_apply_status', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->isNotEmpty();
            $table->primary('id');
            $table->date('date')->isNotEmpty();
            $table->unsignedBigInteger('society_id')->isNotEmpty();
            $table->unsignedBigInteger('installment_id')->nullable(true);
            $table->unsignedBigInteger('available_month_id')->nullable(true);
            $table->bigInteger('installment_apply_societies_id')->nullable(true);
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
        });

        Schema::create('brand', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->isNotEmpty();
            $table->primary('id');
            $table->string('brand')->isNotEmpty();
            $table->timestamps();
        });


        //make relation installment brand_id to id in brand table
        Schema::table('installments', function (Blueprint $table) {
            $table->foreign('brand_id')->references('id')->on('brand');
        });


        //available_month  
        Schema::create('available_month', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->isNotEmpty();
            $table->primary('id');
            $table->unsignedBigInteger("installment_id")->isNotEmpty();
            $table->string('month')->isNotEmpty();
            $table->text("description")->nullable(true);
            $table->integer('nominal')->nullable(true);
            $table->timestamps();
        });

        Schema::table('installment_apply_societies', function (Blueprint $table) {
            $table->foreign('available_month_id')->references('id')->on('available_month');
            $table->foreign('society_id')->references('id')->on('society_users');
            $table->foreign('installment_id')->references('id')->on('installments');
        });

        Schema::table('installment_apply_status', function (Blueprint $table) {
            $table->foreign('society_id')->references('id')->on('society_users');
            $table->foreign('installment_id')->references('id')->on('installments');
            $table->foreign('available_month_id')->references('id')->on('available_month');
            $table->foreign('installment_apply_societies_id')->references('id')->on('installment_apply_societies');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('installments');
        Schema::dropIfExists('installment_apply_societies');
        Schema::dropIfExists('installment_apply_status');
    }
};


// how to make migrate fresh in one file cli command 
// php artisan migrate:fresh --path=/database/migrations/2026_01_31_065023_installment.php