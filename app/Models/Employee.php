<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\EmployeeEducation;
use App\Models\EmployeeExperience;

class Employee extends Model
{
    protected $table = 'employees';

    public $timestamps = false; // ← disables created_at / updated_at

    protected $fillable = [
        'employee_code', 'name', 'guardian_name', 'guardian_profession',
        'email', 'phone', 'emergency_contact', 'address', 'cnic',
        'position', 'department', 'date_joined', 'salary', 'marital_status',
        'religion', 'bank_account', 'referred_by', 'photo'
    ];

    public function education()
{
    return $this->hasMany(EmployeeEducation::class, 'employee_id');
}

public function experience()
{
    return $this->hasMany(EmployeeExperience::class, 'employee_id');
}

public function attendance()
{
    return $this->hasMany(Attendance::class, 'employee_id');
}
}