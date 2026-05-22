@extends('layouts.admin')
@section('title', 'Contact Messages')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Contact Messages</h1>
            <p class="text-sm text-slate-500 mt-0.5">Messages received from the contact page</p>
        </div>
        @if($counts['unread'] > 0)
        <span class="inline-flex items-center gap-1.5 bg-red-100 text-red-700 text-sm font-semibold px-3 py-1.5 rounded-full">
            <span class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
            {{ $counts['unread'] }} unread
        </span>
        @endif
    </div>

    {{-- Status Filter Tabs --}}
    <div class="flex flex-wrap gap-2">
        @foreach([
            'all'      => ['label' => 'All',      'color' => 'slate'],
            'unread'   => ['label' => 'Unread',   'color' => 'red'],
            'read'     => ['label' => 'Read',     'color' => 'blue'],
            'replied'  => ['label' => 'Replied',  'color' => 'green'],
            'archived' => ['label' => 'Archived', 'color' => 'slate'],
        ] as $key => $tab)
        @php $active = (request('status', 'all') === $key); @endphp
        <a href="{{ request()->fullUrlWithQuery(['status' => $key, 'page' => 1]) }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-medium transition-colors
                  {{ $active ? 'bg-amber-500 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-200' }}">
            {{ $tab['label'] }}
            <span class="text-xs {{ $active ? 'bg-white/30 text-white' : 'bg-slate-100 text-slate-600' }} px-1.5 py-0.5 rounded-full font-semibold">
                {{ $counts[$key] }}
            </span>
        </a>
        @endforeach
    </div>

    {{-- Search --}}
    <form method="GET" class="flex gap-2">
        @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
        <div class="relative flex-1 max-w-sm">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
            </svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, subject…"
                   class="w-full pl-9 pr-4 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent">
        </div>
        <button type="submit" class="px-4 py-2 bg-slate-800 text-white text-sm rounded-lg hover:bg-slate-700 transition-colors">Search</button>
        @if(request('search'))
        <a href="{{ request()->fullUrlWithQuery(['search' => null, 'page' => 1]) }}"
           class="px-4 py-2 border border-slate-200 text-slate-600 text-sm rounded-lg hover:bg-slate-50 transition-colors">Clear</a>
        @endif
    </form>

    {{-- Messages Table --}}
    <div class="admin-card overflow-hidden">
        @if($messages->isEmpty())
        <div class="flex flex-col items-center justify-center py-16 text-slate-400">
            <svg class="w-12 h-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <p class="font-medium text-slate-500">No messages found</p>
            <p class="text-sm mt-1">{{ request('search') ? 'Try a different search term.' : 'Contact messages will appear here.' }}</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50">
                        <th class="text-left px-5 py-3 font-semibold text-slate-600">Sender</th>
                        <th class="text-left px-5 py-3 font-semibold text-slate-600">Subject</th>
                        <th class="text-left px-5 py-3 font-semibold text-slate-600 hidden md:table-cell">Preview</th>
                        <th class="text-left px-5 py-3 font-semibold text-slate-600 hidden sm:table-cell">Status</th>
                        <th class="text-left px-5 py-3 font-semibold text-slate-600 hidden lg:table-cell">Received</th>
                        <th class="text-right px-5 py-3 font-semibold text-slate-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($messages as $msg)
                    @php
                        $statusColors = [
                            'unread'   => 'bg-red-100 text-red-700',
                            'read'     => 'bg-blue-100 text-blue-700',
                            'replied'  => 'bg-green-100 text-green-700',
                            'archived' => 'bg-slate-100 text-slate-600',
                        ];
                        $isUnread = $msg->status === 'unread';
                    @endphp
                    <tr class="hover:bg-slate-50 transition-colors {{ $isUnread ? 'bg-amber-50/40' : '' }}">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                @if($isUnread)<span class="w-2 h-2 bg-red-500 rounded-full flex-shrink-0"></span>@else<span class="w-2 h-2 rounded-full flex-shrink-0"></span>@endif
                                <div>
                                    <p class="font-semibold text-slate-800 {{ $isUnread ? '' : 'font-medium' }}">{{ $msg->name }}</p>
                                    <p class="text-slate-500 text-xs">{{ $msg->email }}</p>
                                    @if($msg->phone)<p class="text-slate-400 text-xs">{{ $msg->phone }}</p>@endif
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-medium text-slate-700 {{ $isUnread ? 'font-semibold' : '' }}">
                                {{ $msg->subject ?: '(No subject)' }}
                            </p>
                        </td>
                        <td class="px-5 py-4 hidden md:table-cell">
                            <p class="text-slate-500 truncate max-w-xs">{{ Str::limit($msg->message, 80) }}</p>
                        </td>
                        <td class="px-5 py-4 hidden sm:table-cell">
                            <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold capitalize {{ $statusColors[$msg->status] ?? 'bg-slate-100 text-slate-600' }}">
                                {{ $msg->status }}
                            </span>
                        </td>
                        <td class="px-5 py-4 hidden lg:table-cell text-slate-500 text-xs whitespace-nowrap">
                            {{ $msg->created_at->format('M d, Y') }}<br>
                            <span class="text-slate-400">{{ $msg->created_at->diffForHumans() }}</span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.messages.show', $msg) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-medium rounded-lg transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    View
                                </a>
                                <button type="button"
                                    onclick="openReplyModal({{ $msg->id }}, '{{ addslashes($msg->name) }}', '{{ addslashes($msg->email) }}', '{{ addslashes($msg->subject ?: '(No subject)') }}', '{{ addslashes(Str::limit($msg->message, 500)) }}', '{{ route('admin.messages.reply', $msg) }}')"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 text-white text-xs font-medium rounded-lg transition-colors" style="background-color: #1e293b;"
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                    Reply
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($messages->hasPages())
        <div class="px-5 py-4 border-t border-slate-100">
            {{ $messages->withQueryString()->links() }}
        </div>
        @endif
        @endif
    </div>

</div>

{{-- Quick Reply Modal --}}
<div id="replyModal" class="fixed inset-0 z-50 hidden" aria-modal="true" role="dialog">
    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="closeReplyModal()"></div>

    {{-- Panel --}}
    <div class="absolute right-0 top-0 h-full w-full max-w-xl bg-white shadow-2xl flex flex-col transform translate-x-full transition-transform duration-300 ease-out" id="replyPanel">

        {{-- Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 flex-shrink-0">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                <h2 class="font-semibold text-slate-800" id="modalTitle">Reply to Message</h2>
            </div>
            <button onclick="closeReplyModal()" class="p-2 rounded-lg hover:bg-slate-100 text-slate-500 hover:text-slate-700 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Scrollable content --}}
        <div class="flex-1 overflow-y-auto">

            {{-- Original message --}}
            <div class="px-6 pt-5 pb-4">
                <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <p class="font-semibold text-slate-800 text-sm" id="modalSenderName"></p>
                            <p class="text-xs text-amber-600" id="modalSenderEmail"></p>
                        </div>
                        <span class="text-xs font-semibold text-slate-500 bg-slate-200 px-2 py-0.5 rounded-full" id="modalSubject"></span>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-wrap border-t border-slate-200 pt-3" id="modalMessage"></p>
                </div>
            </div>

            {{-- Reply Form --}}
            <form id="quickReplyForm" method="POST" class="px-6 pb-6 space-y-4">
                @csrf

                <div class="flex items-center gap-2 text-sm text-slate-500 bg-slate-50 rounded-lg px-4 py-2.5 border border-slate-100">
                    <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>To: <strong class="text-slate-700" id="modalToLabel"></strong></span>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Your Reply <span class="text-red-500">*</span></label>
                    <textarea id="quickReplyText" name="admin_reply" rows="10"
                        class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent resize-y transition-colors"
                        placeholder="Write your reply here…"></textarea>
                    <p id="replyError" class="text-red-500 text-xs mt-1 hidden">Please write a reply before sending.</p>
                </div>

                <p class="text-xs text-slate-400 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Reply will be sent via email to <span id="modalEmailHint" class="font-medium"></span>
                </p>
            </form>
        </div>

        {{-- Footer actions --}}
        <div class="flex-shrink-0 px-6 py-4 border-t border-slate-100 flex items-center justify-between gap-3 bg-white">
            <button type="button" onclick="closeReplyModal()"
                class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">
                Cancel
            </button>
            <button type="button" onclick="submitQuickReply()"
                id="sendReplyBtn"
                class="inline-flex items-center gap-2 px-5 py-2.5 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm" style="background-color: #1e293b;"
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                Send Reply
            </button>
        </div>
    </div>
</div>

<script>
function openReplyModal(id, name, email, subject, message, actionUrl) {
    document.getElementById('modalTitle').textContent = 'Reply to ' + name;
    document.getElementById('modalSenderName').textContent = name;
    document.getElementById('modalSenderEmail').textContent = email;
    document.getElementById('modalSubject').textContent = subject;
    document.getElementById('modalMessage').textContent = message;
    document.getElementById('modalToLabel').textContent = name + ' <' + email + '>';
    document.getElementById('modalEmailHint').textContent = email;
    document.getElementById('quickReplyText').value = '';
    document.getElementById('replyError').classList.add('hidden');
    document.getElementById('quickReplyForm').action = actionUrl;

    const modal = document.getElementById('replyModal');
    const panel = document.getElementById('replyPanel');
    modal.classList.remove('hidden');
    requestAnimationFrame(() => {
        panel.style.transform = 'translateX(0)';
    });
    document.body.style.overflow = 'hidden';
}

function closeReplyModal() {
    const panel = document.getElementById('replyPanel');
    panel.style.transform = 'translateX(100%)';
    setTimeout(() => {
        document.getElementById('replyModal').classList.add('hidden');
        document.body.style.overflow = '';
    }, 300);
}

function submitQuickReply() {
    const text = document.getElementById('quickReplyText').value.trim();
    const errEl = document.getElementById('replyError');
    if (text.length < 5) {
        errEl.classList.remove('hidden');
        return;
    }
    errEl.classList.add('hidden');

    const btn = document.getElementById('sendReplyBtn');
    btn.disabled = true;
    btn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg> Sending…';

    document.getElementById('quickReplyForm').submit();
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeReplyModal();
});
</script>
@endsection
