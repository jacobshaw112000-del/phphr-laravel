<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeEducation extends Model
{
    protected $table = 'employee_educations';

    public $timestamps = false;

    protected $fillable = [
        'employee_id',
        'institute',
        'degree',
        'duration',
        'division'
    ];

    public function employee() {
        return $this->belongsTo(Employee::class);
    }
}