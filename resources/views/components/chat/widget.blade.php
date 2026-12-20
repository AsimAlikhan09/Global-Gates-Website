@php
    $chatConfig = [
        'enabled' => (bool) config('chat.enabled'),
        'key' => config('chat.ws.key'),
        'host' => config('chat.ws.host'),
        'port' => (int) config('chat.ws.port'),
        'scheme' => config('chat.ws.scheme'),
        'pusher' => asset('vendor/pusher.min.js'),
        'start' => route('chat.start'),
        'messages' => route('chat.messages', ['uuid' => '00000000-0000-0000-0000-000000000000']),
        'pollOpen' => (int) config('chat.poll_interval_open'),
        'pollClosed' => (int) config('chat.poll_interval_closed'),
        'error' => __('ui.chat_error'),
        'closed' => __('ui.chat_closed'),
    ];
@endphp

@if (config('chat.enabled'))
    <div id="gg-chat" data-gg-chat data-config="{{ json_encode($chatConfig, JSON_UNESCAPED_SLASHES) }}"
         class="fixed bottom-24 end-4 z-50 flex flex-col items-end lg:bottom-24 lg:end-6 print:hidden">

        {{-- Session teaser bubble --}}
        <div data-gg-chat-teaser hidden
             class="gg-chat-pop mb-3 w-64 rounded-2xl rounded-br-sm border border-line bg-white p-4 text-start shadow-e3">
            <button type="button" data-gg-chat-teaser-close aria-label="{{ __('ui.chat_dismiss') }}"
                    class="float-end -me-1 -mt-1 grid h-6 w-6 place-items-center rounded-full text-muted transition hover:bg-ice">
                <x-icon name="x" class="h-3.5 w-3.5" />
            </button>
            <p class="text-sm leading-snug text-ink">{{ __('ui.chat_teaser') }}</p>
            <button type="button" data-gg-chat-teaser-open class="mt-2 text-xs font-semibold text-royal hover:underline">
                {{ __('ui.chat_start') }}
            </button>
        </div>

        {{-- Launcher --}}
        <button type="button" data-gg-chat-launcher aria-label="{{ __('ui.chat_open') }}"
                class="relative grid h-14 w-14 shrink-0 place-items-center rounded-full bg-navy text-white shadow-e3 ring-2 ring-gold/70 transition duration-200 hover:brightness-110">
            <span class="font-display text-sm font-extrabold tracking-tight">GG</span>
            <span class="absolute -bottom-0.5 end-0 grid h-4 w-4 place-items-center rounded-full bg-white">
                <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
            </span>
            <span data-gg-chat-launcher-dot hidden
                  class="absolute -top-1 -end-1 h-3.5 w-3.5 rounded-full border-2 border-white bg-rose-500"></span>
        </button>

        {{-- Panel --}}
        <section data-gg-chat-panel hidden aria-label="{{ __('ui.chat_team') }}"
                 class="fixed inset-x-0 bottom-0 z-50 flex h-[88vh] flex-col overflow-hidden rounded-t-3xl border border-line bg-white shadow-e3 sm:inset-x-auto sm:end-4 sm:w-[380px] sm:rounded-3xl lg:absolute lg:inset-x-auto lg:bottom-16 lg:end-0 lg:h-[560px] lg:w-[380px]">

            {{-- Header --}}
            <header class="gg-cover relative px-4 pb-4 pt-5 text-white">
                <div class="absolute inset-x-0 top-0 h-1" style="background-image: var(--gg-brass)" aria-hidden="true"></div>
                <div class="flex items-center gap-3">
                    <span class="relative grid h-11 w-11 shrink-0 place-items-center rounded-full bg-white/10 font-display text-sm font-extrabold ring-2 ring-gold/60">
                        GG
                        <span class="absolute -bottom-0.5 end-0 h-3.5 w-3.5 rounded-full border-2 border-navy bg-emerald-500"></span>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-display text-sm font-extrabold">{{ __('ui.chat_team') }}</p>
                        <p class="truncate text-[11px] text-slate-300">{{ __('ui.chat_replies') }}</p>
                    </div>
                    <span class="hidden items-center gap-1 rounded-full bg-white/10 px-2 py-1 text-[10px] font-semibold text-gold-soft sm:inline-flex">
                        <x-icon name="shield" class="h-3 w-3" /> {{ __('ui.chat_verified') }}
                    </span>
                    <button type="button" data-gg-chat-close aria-label="{{ __('ui.close') }}"
                            class="grid h-8 w-8 shrink-0 place-items-center rounded-full text-slate-200 transition hover:bg-white/10">
                        <x-icon name="x" class="h-4 w-4" />
                    </button>
                </div>
            </header>

            {{-- Form view --}}
            <div data-gg-chat-view="form" class="flex-1 space-y-3 overflow-y-auto p-4">
                <div class="flex justify-start">
                    <div class="max-w-[85%] rounded-2xl rounded-bl-sm bg-ice px-4 py-2.5 text-sm leading-snug text-navy">
                        {{ __('ui.chat_opening') }}
                    </div>
                </div>

                <div class="flex flex-wrap gap-2">
                    @foreach (['chat_chip_study', 'chat_chip_work', 'chat_chip_eligibility', 'chat_chip_case'] as $chip)
                        <button type="button" data-gg-chip="{{ __('ui.' . $chip) }}"
                                class="rounded-full border border-line bg-white px-3.5 py-2 text-xs font-semibold text-navy transition hover:border-royal hover:bg-ice">
                            {{ __('ui.' . $chip) }}
                        </button>
                    @endforeach
                </div>

                <form data-gg-chat-start class="space-y-3 pt-1">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-muted">{{ __('ui.chat_name') }}</label>
                        <input name="name" required maxlength="120" autocomplete="name" placeholder="{{ __('ui.chat_name_placeholder') }}"
                               class="min-h-[44px] w-full rounded-xl border border-line bg-marble px-3 text-sm text-ink focus:border-royal focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-muted">{{ __('ui.chat_phone') }}</label>
                        <input name="phone" required maxlength="32" inputmode="tel" autocomplete="tel" placeholder="{{ __('ui.chat_phone_placeholder') }}"
                               class="min-h-[44px] w-full rounded-xl border border-line bg-marble px-3 text-sm text-ink focus:border-royal focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-muted">{{ __('ui.chat_message') }}</label>
                        <textarea name="message" required maxlength="2000" rows="3" data-gg-first-message
                                  placeholder="{{ __('ui.chat_message_placeholder') }}"
                                  class="w-full rounded-xl border border-line bg-marble px-3 py-2.5 text-sm text-ink focus:border-royal focus:outline-none"></textarea>
                    </div>
                    <div class="sr-only" aria-hidden="true">
                        <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>
                    <input type="hidden" name="started_from" data-gg-started-from>
                    <p data-gg-chat-error hidden class="text-xs font-medium text-rose-600"></p>
                    <button type="submit"
                            class="min-h-[44px] w-full rounded-full bg-royal text-sm font-semibold text-white transition hover:brightness-110">
                        {{ __('ui.chat_start') }}
                    </button>
                    <p class="pb-1 text-center text-[11px] leading-snug text-muted">{{ __('ui.chat_privacy') }}</p>
                </form>
            </div>

            {{-- Thread view --}}
            <div data-gg-chat-view="thread" hidden class="flex flex-1 flex-col overflow-hidden">
                <div data-gg-thread class="flex-1 space-y-3 overflow-y-auto p-4" aria-live="polite"></div>
                <form data-gg-chat-send class="border-t border-line p-3">
                    <div class="flex items-end gap-2">
                        <textarea data-gg-send-body rows="1" maxlength="2000" placeholder="{{ __('ui.chat_input_placeholder') }}"
                                  class="max-h-28 min-h-[44px] flex-1 resize-none rounded-2xl border border-line bg-marble px-3.5 py-3 text-sm text-ink focus:border-royal focus:outline-none"></textarea>
                        <button type="submit" aria-label="{{ __('ui.chat_send') }}"
                                class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-royal text-white transition hover:brightness-110">
                            <x-icon name="send" class="h-4 w-4 rtl-flip" />
                        </button>
                    </div>
                    <p data-gg-chat-send-error hidden class="mt-1 text-xs font-medium text-rose-600"></p>
                </form>
            </div>
        </section>

        {{-- Bubble templates (kept in <template> so Tailwind sees the classes) --}}
        <template data-gg-chat-tpl="visitor">
            <div class="flex justify-end">
                <div class="max-w-[82%] rounded-2xl rounded-br-sm bg-royal px-3.5 py-2 text-sm leading-snug text-white">
                    <p class="break-words whitespace-pre-line" data-body></p>
                    <span class="mt-1 flex items-center justify-end gap-1 text-[10px] text-white/70">
                        <span data-time></span>
                        <span data-ticks aria-hidden="true">&check;</span>
                    </span>
                </div>
            </div>
        </template>

        <template data-gg-chat-tpl="staff">
            <div class="flex justify-start">
                <div class="max-w-[82%] rounded-2xl rounded-bl-sm bg-ice px-3.5 py-2 text-sm leading-snug text-navy">
                    <p class="break-words whitespace-pre-line" data-body></p>
                    <span class="mt-1 block text-[10px] text-muted" data-time></span>
                </div>
            </div>
        </template>

        <template data-gg-chat-tpl="typing">
            <div class="flex justify-start" data-typing>
                <div class="flex items-center gap-1 rounded-2xl rounded-bl-sm bg-ice px-4 py-3">
                    <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-muted [animation-delay:-0.3s]"></span>
                    <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-muted [animation-delay:-0.15s]"></span>
                    <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-muted"></span>
                </div>
            </div>
        </template>
    </div>
@endif
