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
         Schema::table('users', function (Blueprint $table) {

            $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->onDelete('cascade');
            $table->foreignId('class_id')->nullable()->constrained('classes')->onDelete('cascade');

            $table->string('student_name')->nullable();
            $table->string('roll_no')->nullable();
            $table->string('status')->default(1);

            $table->enum('gender',['male','female'])->nullable();
            $table->string('father_name')->nullable();
            $table->string('phone')->nullable();
            $table->date('admission_date')->nullable();
            $table->string('father_cnic')->nullable();
            $table->string('b_form_no')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->text('address')->nullable();
            $table->string('photo')->nullable();
            $table->string('parent_phone')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
   Schema::table('users', function (Blueprint $table) {

            $table->dropForeign(['academic_year_id']);
            $table->dropForeign(['class_id']);



            $table->dropColumn([
                'academic_year_id',
                'class_id',
                'fee_head_id',
                'student_name',
                'gender',
                'father_name',
                'father_cnic',
                'b_form_no',
                'phone',
                'admission_date',
                'date_of_birth',
                'address',
                'photo',
            ]);
        });

    }
};
