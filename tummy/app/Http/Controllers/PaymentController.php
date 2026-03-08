<?php

namespace App\Http\Controllers;

use App\Mail\PaymentConfirmationMail;
use App\Models\Payment;
use App\Models\Staff;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class PaymentController extends Controller
{
    private function razorpay(): Api
    {
        $keyId = (string) config('services.razorpay.key_id');
        $keySecret = (string) config('services.razorpay.key_secret');

        if ($keyId === '' || $keySecret === '') {
            throw new \RuntimeException('Razorpay keys missing in .env');
        }

        return new Api($keyId, $keySecret);
    }

    public function index()
    {
        $payments = Payment::with(['student', 'course'])->latest()->get();
        $students = Student::with('course')->orderBy('name')->get();
        return view('admin.payments.index', compact('payments', 'students'));
    }

    public function createOrder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:students,id',
            'months' => 'required|integer|min:1|max:12',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $student = Student::with('course')->findOrFail($request->student_id);
        if (!$student->course) {
            return response()->json(['message' => 'Student has no course assigned'], 422);
        }

        $amount = $student->course->fee * $request->months;
        $amountPaise = $amount * 100;

        try {
            $order = $this->razorpay()->order->create([
                'receipt' => 'EDU-' . time(),
                'amount' => $amountPaise,
                'currency' => 'INR',
                'payment_capture' => 1,
            ]);

            $payment = Payment::create([
                'student_id' => $student->id,
                'course_id' => $student->course_id,
                'razorpay_order_id' => $order->id,
                'amount' => $amount,
                'months' => $request->months,
                'status' => 'pending',
                'invoice_no' => 'INV-' . strtoupper(uniqid()),
            ]);

            return response()->json([
                'status' => 'success',
                'order_id' => $order->id,
                'amount' => $amountPaise,
                'payment_id' => $payment->id,
                'student_name' => $student->name,
                'student_email' => $student->email,
                'student_phone' => $student->phone,
                'key_id' => config('services.razorpay.key_id'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Create order failed: ' . $e->getMessage());
            return response()->json(['message' => 'Order creation failed'], 500);
        }
    }

    public function verifyPayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'razorpay_payment_id' => 'required|string',
            'razorpay_order_id' => 'required|string',
            'razorpay_signature' => 'required|string',
            'payment_id' => 'required|exists:payments,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $this->razorpay()->utility->verifyPaymentSignature([
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ]);

            $payment = Payment::with(['student', 'course'])->findOrFail($request->payment_id);
            $payment->update([
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            try {
                $pdf = Pdf::loadView('admin.payments.invoice', ['payment' => $payment]);
                Mail::to($payment->student->email)->send(new PaymentConfirmationMail($payment, $pdf->output()));
            } catch (\Throwable $e) {
                Log::error('Mail/PDF failed for payment ' . $payment->id . ': ' . $e->getMessage());
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Payment successful',
                'invoice_no' => $payment->invoice_no,
                'payment_id' => $payment->id,
            ]);
        } catch (SignatureVerificationError $e) {
            return response()->json(['message' => 'Signature verification failed'], 422);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'Payment verification failed'], 500);
        }
    }

    public function downloadInvoice($id)
    {
        $payment = Payment::with(['student', 'course'])->findOrFail($id);
        if ($payment->status !== 'paid') {
            abort(403, 'Invoice available only for paid payments');
        }

        $pdf = Pdf::loadView('admin.payments.invoice', compact('payment'));
        return $pdf->download('Invoice-' . $payment->invoice_no . '.pdf');
    }

    public function getStaffList()
    {
        $staff = Staff::select('id', 'name', 'subject')->orderBy('name')->get();
        return response()->json(['staff' => $staff]);
    }
}
