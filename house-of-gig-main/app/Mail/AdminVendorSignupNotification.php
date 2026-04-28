<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminVendorSignupNotification extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;   // 👈 IMPORTANT

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function build()
    {
        return $this->subject('New Vendor Registration - Approval Required')
                    ->view('emails.admin.vendor-signup-notification');
    }
}

