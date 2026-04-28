<?php
// app/Mail/VendorRejected.php
namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VendorRejected extends Mailable
{
    use Queueable, SerializesModels;

    public $vendor;
    public $reason;

    public function __construct(User $vendor, $reason)
    {
        $this->vendor = $vendor;
        $this->reason = $reason;
    }

    public function build()
    {
        return $this->subject('Vendor Account Application Status - House of Gig')
                    ->view('emails.vendor.rejected');
    }
}