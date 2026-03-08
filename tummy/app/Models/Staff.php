<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model {
    use HasFactory;
    protected $table    = 'staff'; // prevent Laravel auto-pluralising to 'staffs'
    protected $fillable = ['name', 'email', 'phone', 'subject', 'salary'];
    public function students() { return $this->hasMany(Student::class); }
}
