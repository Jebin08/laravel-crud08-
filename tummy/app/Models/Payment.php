<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model {
    use HasFactory;
    protected $fillable = [
        'student_id','course_id','invoice_no',
        'razorpay_order_id','razorpay_payment_id','razorpay_signature',
        'amount','months','status','paid_at',
    ];
    protected $casts = ['paid_at' => 'datetime'];
    public function student() { return $this->belongsTo(Student::class); }
    public function course()  { return $this->belongsTo(Course::class); }
}
