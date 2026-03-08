<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use App\Models\Payment;

class PaymentConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Payment $payment;        // public → auto-available in Blade view
    protected string $pdfContent;   // binary PDF content

    public function __construct(Payment $payment, string $pdfContent)
    {
        $this->payment    = $payment;
        $this->pdfContent = $pdfContent;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '✅ Payment Confirmed – ' . $this->payment->invoice_no . ' | EduPay',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.payment_confirmation');
    }

    public function attachments(): array
    {
        return [
            Attachment::fromData(
                fn () => $this->pdfContent,
                'Invoice-' . $this->payment->invoice_no . '.pdf'
            )->withMime('application/pdf'),
        ];
    }
}
