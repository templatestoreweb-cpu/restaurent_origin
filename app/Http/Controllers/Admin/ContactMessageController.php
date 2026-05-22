<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ContactReply;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $query = ContactMessage::latest();

        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $s = $request->search;
            $query->where(fn($q) => $q
                ->where('name',    'LIKE', "%{$s}%")
                ->orWhere('email', 'LIKE', "%{$s}%")
                ->orWhere('subject','LIKE',"%{$s}%")
                ->orWhere('message','LIKE',"%{$s}%")
            );
        }

        $messages = $query->paginate(20)->withQueryString();

        $counts = [
            'all'      => ContactMessage::count(),
            'unread'   => ContactMessage::where('status','unread')->count(),
            'read'     => ContactMessage::where('status','read')->count(),
            'replied'  => ContactMessage::where('status','replied')->count(),
            'archived' => ContactMessage::where('status','archived')->count(),
        ];

        return view('admin.messages.index', compact('messages', 'counts'));
    }

    public function show(ContactMessage $message): View
    {
        if ($message->status === 'unread') {
            $message->update(['status' => 'read']);
        }

        return view('admin.messages.show', compact('message'));
    }

    public function reply(Request $request, ContactMessage $message)
    {
        $request->validate([
            'admin_reply' => 'required|string|min:5|max:5000',
        ]);

        try {
            Mail::to($message->email, $message->name)
                ->send(new ContactReply($message, $request->admin_reply));

            $message->update([
                'admin_reply' => $request->admin_reply,
                'replied_at'  => now(),
                'status'      => 'replied',
            ]);

            return back()->with('success', "Reply sent to {$message->name} ({$message->email}).");

        } catch (\Exception $e) {
            Log::error('ContactReply mail failed', [
                'to'      => $message->email,
                'error'   => $e->getMessage(),
                'class'   => get_class($e),
                'host'    => config('mail.mailers.smtp.host'),
                'port'    => config('mail.mailers.smtp.port'),
                'user'    => config('mail.mailers.smtp.username'),
                'has_pass'=> !empty(config('mail.mailers.smtp.password')),
            ]);

            $msg  = $e->getMessage();
            $hint = '';

            if (str_contains($msg, 'Username and Password not accepted') || str_contains($msg, '535')) {
                $hint = 'Gmail rejected the password. Use a Gmail App Password (not your login password). Generate at: https://myaccount.google.com/apppasswords';
            } elseif (str_contains($msg, 'Connection refused') || str_contains($msg, 'timed out')) {
                $hint = 'Cannot reach smtp.gmail.com:587. Your hosting may block outbound SMTP — try port 465 with MAIL_ENCRYPTION=ssl, or use a transactional mail service.';
            } elseif (empty(config('mail.mailers.smtp.password'))) {
                $hint = 'MAIL_PASSWORD is empty! Set it in .env to your Gmail App Password.';
            } else {
                $hint = 'Check storage/logs/laravel.log for full error details.';
            }

            return back()
                ->withInput()
                ->with('mail_error', $msg)
                ->with('mail_hint', $hint)
                ->with('error', 'Email failed to send. See details below.');
        }
    }

    public function updateStatus(Request $request, ContactMessage $message)
    {
        $request->validate(['status' => 'required|in:unread,read,replied,archived']);
        $message->update(['status' => $request->status]);
        return back()->with('success', 'Message status updated.');
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();
        return redirect()->route('admin.messages.index')->with('success', 'Message deleted.');
    }
}
