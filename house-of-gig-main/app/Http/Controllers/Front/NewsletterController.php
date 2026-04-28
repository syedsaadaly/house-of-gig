<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Mail\NewsletterSubscribed;
use App\Models\Newsletter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:newsletters,email'
        ]);

        $newsletter =  Newsletter::create([
            'email' => $request->email,
            'ip_address' => $request->ip()
        ]);
        // Mail::to($newsletter->email)
        //     ->send(new NewsletterSubscribed($newsletter->email));
        
            Mail::to(config('mail.from.address'))
             ->send(new NewsletterSubscribed($newsletter->email));


        return back()->with('success', 'Thanks for subscribing!');
    }

}
