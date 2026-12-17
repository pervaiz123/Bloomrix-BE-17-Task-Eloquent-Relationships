<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();

            $table->string('employee_code', 30)->unique();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email', 150)->unique();
            $table->string('phone', 30)->nullable();

            $table->foreignId('department_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('designation_id')
                ->constrained()
                ->restrictOnDelete();

            $table->date('date_of_joining');
            $table->string('employment_type', 30)->default('permanent');
            $table->decimal('salary', 12, 2);
            $table->string('status', 20)->default('active');
            $table->text('address')->nullable();

            $table->index('department_id');
            $table->index('designation_id');
            $table->index('status');
            $table->index('date_of_joining');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};