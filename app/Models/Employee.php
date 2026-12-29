<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use App\Models\Department;


class Employee extends Model
{
    protected $fillable = [
        'department_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'designation',
        'salary',
        'join_date',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id', 'id'); 
        //department_id is the foreign key in the employees table, id is the primary key in the departments table
    }
}
