<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model {
    use HasFactory;
    protected $fillable = ['name', 'description', 'duration', 'fee'];
    public function students() { return $this->hasMany(Student::class); }
    public function payments() { return $this->hasMany(Payment::class); }
}
