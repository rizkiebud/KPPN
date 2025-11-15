<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CompanyInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        $companyInfo = CompanyInfo::first();
        return view('frontend.contact', compact('companyInfo'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Here you can implement email sending functionality
        // For now, we'll just redirect with a success message

        // Example: Mail::to('info@kppn.com')->send(new ContactMail($validated));

        return redirect()->back()->with('success', 'Thank you for contacting us. We will get back to you soon!');
    }
}
