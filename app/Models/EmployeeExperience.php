<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class EmployeeExperience extends Model {
    protected $table = 'employee_experiences';
    public $timestamps = false;
    protected $fillable = ['employee_id', 'company', 'position', 'duration', 'responsibilities'];

    public function employee() {
        return $this->belongsTo(Employee::class);
    }
}