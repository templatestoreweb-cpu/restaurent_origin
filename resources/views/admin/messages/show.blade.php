@extends('layouts.admin')
@section('title', 'Message from '.$message->name)

@section('content')
<div class="max-w-4xl space-y-6">

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl text-sm">
        <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 space-y-2">
        <div class="flex items-center gap-2 text-red-700 font-semibold text-sm">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('error') }}
        </div>
        @if(session('mail_hint'))
        <p class="text-sm text-red-700 pl-7">
            <strong>Fix:</strong> {{ session('mail_hint') }}
        </p>
        @endif
        @if(session('mail_error'))
        <details class="pl-7">
            <summary class="text-xs text-red-500 cursor-pointer hover:text-red-700">Show technical details</summary>
            <pre class="mt-2 text-xs bg-red-100 text-red-800 rounded-lg p-3 overflow-x-auto whitespace-pre-wrap">{{ session('mail_error') }}</pre>
        </details>
        @endif
        <p class="text-xs text-red-500 pl-7">
            Visit <a href="{{ route('admin.mail-test') }}" target="_blank" class="underline font-medium">/admin/mail-test</a> to diagnose your mail configuration.
        </p>
    </div>
    @endif
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <a href="{{ route('admin.messages.index') }}" class="text-sm text-slate-500 hover:text-slate-700 flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Messages
        </a>
        <div class="flex items-center gap-2">
            {{-- Status badge --}}
            @php
                $statusColors = ['unread'=>'bg-red-100 text-red-700','read'=>'bg-blue-100 text-blue-700','replied'=>'bg-green-100 text-green-700','archived'=>'bg-slate-100 text-slate-600'];
            @endphp
            <span class="px-3 py-1 rounded-full text-xs font-semibold capitalize {{ $statusColors[$message->status] ?? 'bg-slate-100 text-slate-600' }}">
                {{ $message->status }}
            </span>

            {{-- Archive / Unarchive --}}
            <form method="POST" action="{{ route('admin.messages.status', $message) }}">
                @csrf @method('PATCH')
                @if($message->status === 'archived')
                    <input type="hidden" name="status" value="read">
                    <button type="submit" class="text-xs px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50 text-slate-600 transition-colors">Unarchive</button>
                @else
                    <input type="hidden" name="status" value="archived">
                    <button type="submit" class="text-xs px-3 py-1.5 border border-slate-200 rounded-lg hover:bg-slate-50 text-slate-600 transition-colors">Archive</button>
                @endif
            </form>

            {{-- Delete --}}
            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message permanently?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-xs px-3 py-1.5 border border-red-200 text-red-600 rounded-lg hover:bg-red-50 transition-colors">Delete</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left: Message + Reply --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Original Message --}}
            <div class="admin-card overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-start justify-between gap-4">
                    <div>
                        <h2 class="font-semibold text-slate-800 text-lg">
                            {{ $message->subject ?: '(No subject)' }}
                        </h2>
                        <p class="text-sm text-slate-500 mt-0.5">
                            From <span class="font-medium text-slate-700">{{ $message->name }}</span>
                            &bull; {{ $message->created_at->format('M d, Y \a\t g:i A') }}
                            &bull; <span class="text-slate-400 text-xs">{{ $message->created_at->diffForHumans() }}</span>
                        </p>
                    </div>
                </div>
                <div class="px-6 py-5">
                    <div class="bg-slate-50 rounded-xl p-5 text-slate-700 text-sm leading-relaxed whitespace-pre-wrap border border-slate-100">{{ $message->message }}</div>
                </div>
            </div>

            {{-- Previous Reply (if any) --}}
            @if($message->admin_reply)
            <div class="admin-card overflow-hidden border-l-4 border-l-green-400">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-2">
                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                    <h3 class="font-semibold text-slate-800 text-sm">Your Previous Reply</h3>
                    <span class="ml-auto text-xs text-slate-400">Sent {{ $message->replied_at?->format('M d, Y \a\t g:i A') }}</span>
                </div>
                <div class="px-6 py-5">
                    <div class="bg-green-50 rounded-xl p-5 text-slate-700 text-sm leading-relaxed whitespace-pre-wrap border border-green-100">{{ $message->admin_reply }}</div>
                </div>
            </div>
            @endif

            {{-- Reply Form --}}
            <div class="admin-card overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                    <h3 class="font-semibold text-slate-800">
                        {{ $message->admin_reply ? 'Send Another Reply' : 'Reply to Message' }}
                    </h3>
                </div>
                <form method="POST" action="{{ route('admin.messages.reply', $message) }}" class="px-6 py-5 space-y-4">
                    @csrf
                    <div class="flex items-center gap-2 text-sm text-slate-500 bg-slate-50 rounded-lg px-4 py-2.5 border border-slate-100">
                        <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>To: <strong class="text-slate-700">{{ $message->name }}</strong> &lt;{{ $message->email }}&gt;</span>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Your Reply <span class="text-red-500">*</span></label>
                        <textarea name="admin_reply" rows="8"
                            class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent resize-y transition-colors @error('admin_reply') border-red-400 @enderror"
                            placeholder="Write your reply here…">{{ old('admin_reply', $message->status === 'replied' ? '' : '') }}</textarea>
                        @error('admin_reply')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <p class="text-xs text-slate-400">
                            <svg class="w-3.5 h-3.5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Reply will be sent via email to {{ $message->email }}
                        </p>
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            Send Reply
                        </button>
                    </div>
                </form>
            </div>

        </div>

        {{-- Right: Sender Info --}}
        <div class="space-y-5">

            {{-- Sender Details --}}
            <div class="admin-card p-5 space-y-4">
                <h3 class="font-semibold text-slate-800 text-sm border-b border-slate-100 pb-3">Sender Details</h3>

                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0">
                        <span class="text-amber-700 font-bold text-lg">{{ strtoupper(substr($message->name, 0, 1)) }}</span>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-800">{{ $message->name }}</p>
                        <p class="text-xs text-slate-500">Contact</p>
                    </div>
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-slate-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <div>
                            <p class="text-slate-500 text-xs">Email</p>
                            <a href="mailto:{{ $message->email }}" class="text-amber-600 hover:text-amber-700 break-all">{{ $message->email }}</a>
                        </div>
                    </div>

                    @if($message->phone)
                    <div class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-slate-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <div>
                            <p class="text-slate-500 text-xs">Phone</p>
                            <a href="tel:{{ $message->phone }}" class="text-slate-700 hover:text-slate-900">{{ $message->phone }}</a>
                        </div>
                    </div>
                    @endif

                    <div class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-slate-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <div>
                            <p class="text-slate-500 text-xs">Received</p>
                            <p class="text-slate-700">{{ $message->created_at->format('M d, Y') }}</p>
                            <p class="text-slate-400 text-xs">{{ $message->created_at->format('g:i A') }} &bull; {{ $message->created_at->diffForHumans() }}</p>
                        </div>
                    </div>

                    @if($message->ip_address)
                    <div class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-slate-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        <div>
                            <p class="text-slate-500 text-xs">IP Address</p>
                            <p class="text-slate-600 font-mono text-xs">{{ $message->ip_address }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Reply Status --}}
            <div class="admin-card p-5 space-y-3">
                <h3 class="font-semibold text-slate-800 text-sm border-b border-slate-100 pb-3">Reply Status</h3>
                @if($message->replied_at)
                <div class="flex items-center gap-2 text-green-700 bg-green-50 rounded-lg px-3 py-2.5">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <div>
                        <p class="text-sm font-medium">Replied</p>
                        <p class="text-xs text-green-600">{{ $message->replied_at->format('M d, Y \a\t g:i A') }}</p>
                    </div>
                </div>
                @else
                <div class="flex items-center gap-2 text-amber-700 bg-amber-50 rounded-lg px-3 py-2.5">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-sm font-medium">Awaiting reply</p>
                </div>
                @endif

                {{-- Quick status change --}}
                <form method="POST" action="{{ route('admin.messages.status', $message) }}" class="pt-1">
                    @csrf @method('PATCH')
                    <label class="text-xs text-slate-500 font-medium block mb-1.5">Change status</label>
                    <div class="flex gap-2">
                        <select name="status" class="flex-1 text-sm border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400">
                            @foreach(['unread','read','replied','archived'] as $s)
                            <option value="{{ $s }}" {{ $message->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-3 py-2 bg-slate-800 text-white text-xs rounded-lg hover:bg-slate-700 transition-colors">Save</button>
                    </div>
                </form>
            </div>

            {{-- Navigation --}}
            <div class="admin-card p-4 flex justify-between">
                @php
                    $prev = \App\Models\ContactMessage::where('id','<',$message->id)->orderBy('id','desc')->first();
                    $next = \App\Models\ContactMessage::where('id','>',$message->id)->orderBy('id','asc')->first();
                @endphp
                @if($prev)
                <a href="{{ route('admin.messages.show', $prev) }}" class="flex items-center gap-1.5 text-sm text-slate-600 hover:text-slate-900 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Newer
                </a>
                @else<span></span>@endif
                @if($next)
                <a href="{{ route('admin.messages.show', $next) }}" class="flex items-center gap-1.5 text-sm text-slate-600 hover:text-slate-900 transition-colors">
                    Older
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                @else<span></span>@endif
            </div>

        </div>
    </div>
</div>
@endsection
