@extends('layouts.admin')

@section('title', 'Chat · ' . $conversation->visitor_name)

@section('content')
    <div class="mb-4 flex items-center justify-between gap-3">
        <a href="{{ route('admin.chat.index') }}" class="text-sm text-royal hover:underline">&larr; Back to inbox</a>
        <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold {{ $conversation->status === \App\Enums\ChatStatus::Open ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
            {{ ucfirst($conversation->status->value) }}
        </span>
    </div>

    <div class="grid gap-4 lg:grid-cols-3">
        <div class="flex h-[72vh] flex-col rounded-xl border border-slate-200 bg-white lg:col-span-2">
            <div id="thread" class="flex-1 space-y-3 overflow-y-auto p-5">
                @foreach ($conversation->messages as $message)
                    <div class="flex {{ $message->sender === \App\Enums\ChatSender::Visitor ? 'justify-start' : 'justify-end' }}" data-message-id="{{ $message->id }}">
                        <div class="max-w-[80%] rounded-2xl px-4 py-2 text-sm {{ $message->sender === \App\Enums\ChatSender::Visitor ? 'rounded-bl-sm bg-slate-100 text-slate-700' : 'rounded-br-sm bg-royal text-white' }}">
                            <p class="whitespace-pre-line break-words">{{ $message->body }}</p>
                            <span class="mt-1 block text-[10px] {{ $message->sender === \App\Enums\ChatSender::Visitor ? 'text-slate-400' : 'text-white/70' }}">{{ $message->created_at?->format('d M, H:i') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <form id="reply-form" class="border-t border-slate-200 p-3">
                <div class="flex items-end gap-2">
                    <textarea id="reply-body" rows="2" required maxlength="2000" placeholder="Write a reply…"
                              class="flex-1 resize-none rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-royal focus:outline-none"></textarea>
                    <button class="rounded-lg bg-royal px-4 py-2.5 text-sm font-semibold text-white">Send</button>
                </div>
                <p id="reply-error" class="mt-1 hidden text-xs text-rose-600"></p>
            </form>
        </div>

        <aside class="space-y-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <h3 class="mb-3 font-display text-sm font-bold text-navy">Visitor</h3>
                <dl class="space-y-3 text-sm">
                    <div>
                        <dt class="text-xs uppercase text-slate-400">Name</dt>
                        <dd class="font-medium text-slate-700">{{ $conversation->visitor_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase text-slate-400">WhatsApp</dt>
                        <dd class="font-medium text-slate-700">
                            <a href="tel:{{ $conversation->visitor_phone }}" class="text-royal hover:underline">{{ $conversation->visitor_phone }}</a>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase text-slate-400">Started from</dt>
                        <dd class="break-all font-medium text-slate-700">{{ $conversation->started_from ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase text-slate-400">Started</dt>
                        <dd class="font-medium text-slate-700">{{ $conversation->created_at?->format('d M Y, H:i') }}</dd>
                    </div>
                </dl>
            </div>

            @if ($conversation->lead)
                <div class="rounded-xl border border-slate-200 bg-white p-5">
                    <h3 class="mb-3 font-display text-sm font-bold text-navy">Linked lead</h3>
                    <a href="{{ route('admin.leads.show', $conversation->lead) }}" class="text-sm font-semibold text-royal hover:underline">
                        Lead #{{ $conversation->lead->id }} · {{ $conversation->lead->name }}
                    </a>
                    <p class="mt-1 text-xs text-slate-400">{{ $conversation->lead->phone }}@if($conversation->lead->email) · {{ $conversation->lead->email }}@endif</p>
                </div>
            @endif

            @if ($conversation->status === \App\Enums\ChatStatus::Open)
                <form method="POST" action="{{ route('admin.chat.close', $conversation) }}" class="rounded-xl border border-slate-200 bg-white p-5">
                    @csrf
                    <button class="w-full rounded-lg border border-slate-300 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">Close conversation</button>
                </form>
            @endif
        </aside>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var thread = document.getElementById('thread');
            var form = document.getElementById('reply-form');
            var body = document.getElementById('reply-body');
            var error = document.getElementById('reply-error');
            var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            var conversationUuid = @json($conversation->uuid);

            thread.scrollTop = thread.scrollHeight;

            function escapeHtml(value) {
                var div = document.createElement('div');
                div.textContent = value;
                return div.innerHTML;
            }

            function append(sender, text, time, id) {
                if (id && thread.querySelector('[data-message-id="' + id + '"]')) return;
                var wrap = document.createElement('div');
                wrap.className = 'flex ' + (sender === 'visitor' ? 'justify-start' : 'justify-end');
                if (id) wrap.setAttribute('data-message-id', id);
                var bubble = document.createElement('div');
                bubble.className = 'max-w-[80%] rounded-2xl px-4 py-2 text-sm ' + (sender === 'visitor'
                    ? 'rounded-bl-sm bg-slate-100 text-slate-700'
                    : 'rounded-br-sm bg-royal text-white');
                var p = document.createElement('p');
                p.className = 'whitespace-pre-line break-words';
                p.textContent = text;
                var meta = document.createElement('span');
                meta.className = 'mt-1 block text-[10px] ' + (sender === 'visitor' ? 'text-slate-400' : 'text-white/70');
                meta.textContent = time;
                bubble.appendChild(p);
                bubble.appendChild(meta);
                wrap.appendChild(bubble);
                thread.appendChild(wrap);
                thread.scrollTop = thread.scrollHeight;
            }

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                var text = body.value.trim();
                if (! text) return;
                error.classList.add('hidden');
                fetch('{{ route('admin.chat.reply', $conversation) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token,
                    },
                    body: JSON.stringify({ body: text }),
                }).then(function (response) {
                    if (! response.ok) throw new Error('failed');
                    return response.json();
                }).then(function (data) {
                    var message = data.message;
                    var time = new Date(message.created_at).toLocaleString([], { day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit' });
                    append('staff', message.body, time, message.id);
                    body.value = '';
                }).catch(function () {
                    error.textContent = 'Could not send. Please try again.';
                    error.classList.remove('hidden');
                });
            });

            // Live updates for this conversation.
            if (window.GGChatAdmin) {
                window.GGChatAdmin.conversationUuid = conversationUuid;
                window.GGChatAdmin.onMessage(function (data) {
                    if (data.conversation_uuid !== conversationUuid) return;
                    var time = new Date(data.created_at).toLocaleString([], { day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit' });
                    append(data.sender, data.body, time, data.id);
                });
            }
        })();
    </script>
@endpush
