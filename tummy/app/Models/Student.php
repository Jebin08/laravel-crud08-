<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model {
    use HasFactory;
    protected $fillable = ['name', 'email', 'phone', 'address', 'dob', 'course_id', 'staff_id', 'photo'];
    public function course()   { return $this->belongsTo(Course::class); }
    public function staff()    { return $this->belongsTo(Staff::class); }
    public function payments() { return $this->hasMany(Payment::class); }
}
