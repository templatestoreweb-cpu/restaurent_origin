<?php
namespace App\Http\Controllers\Public;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class ContactController extends Controller {
    public function store(Request $request) {
        $request->validate([
            'name'=>'required|string|max:100',
            'email'=>'required|email',
            'phone'=>'nullable|string|max:20',
            'subject'=>'nullable|string|max:200',
            'message'=>'required|string|min:10|max:2000',
        ]);
        ContactMessage::create($request->only('name','email','phone','subject','message') + ['ip_address'=>$request->ip()]);
        return back()->with('success','Thank you! Your message has been sent. We\'ll respond within 24 hours.');
    }
    public function newsletter(Request $request) {
        $request->validate(['email'=>'required|email','name'=>'nullable|string|max:100']);
        NewsletterSubscriber::firstOrCreate(['email'=>$request->email], ['name'=>$request->name,'is_active'=>true]);
        return back()->with('newsletter_success','You\'ve been subscribed to our newsletter!');
    }
}
