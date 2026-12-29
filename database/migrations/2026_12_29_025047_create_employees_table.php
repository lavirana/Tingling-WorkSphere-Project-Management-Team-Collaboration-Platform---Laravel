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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();

            //Depatment Relationship
            $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('designation')->nullable();
            $table->decimal('salary', 10, 2);
            $table->date('join_date');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**foreignId()	Foreign key column create karta hai
constrained()	Departments table se connect karta hai
cascadeOnDelete()	Department delete hone par uske employees bhi delete honge
unique()	Duplicate email allow nahi karega
nullable()	Field optional hai
decimal(10, 2)	Salary mein 2 decimal places
default(true)	Default active status 
*/

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
