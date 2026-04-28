<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use Illuminate\Support\Facades\Log;

class NewsletterController extends Controller
{
    public function index()
    {
        try {
            $newsletters = Newsletter::latest()->paginate(20);
            return view('admin.newsletters.index', compact('newsletters'));
        } catch (\Throwable $e) {
            Log::error($e);
            return back()->with('error', 'Unable to load newsletters.');
        }
    }

    public function destroy(Newsletter $newsletter)
    {
        try {
            $newsletter->delete();
            return back()->with('success', 'Newsletter entry deleted successfully.');
        } catch (\Throwable $e) {
            Log::error($e);
            return back()->with('error', 'Failed to delete newsletter entry.');
        }
    }
}
