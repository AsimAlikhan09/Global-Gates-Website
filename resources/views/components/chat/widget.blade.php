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

        {{-- Launcher: chat icon, turns into a close icon while the panel is open --}}
        <button type="button" data-gg-chat-launcher aria-label="{{ __('ui.chat_open') }}" aria-expanded="false" aria-controls="gg-chat-panel"
                class="gg-launcher group relative grid h-14 w-14 shrink-0 place-items-center rounded-full bg-navy text-white shadow-e3 ring-2 ring-gold/70 transition duration-200 hover:bg-royal">
            <x-icon name="chat" class="gg-launcher-open h-6 w-6" />
            <x-icon name="x" class="gg-launcher-close h-6 w-6" />
            <span data-gg-chat-launcher-dot hidden
                  class="absolute -top-0.5 -end-0.5 h-4 w-4 rounded-full border-2 border-white bg-rose-500"></span>
        </button>

        {{-- Panel --}}
        <section id="gg-chat-panel" data-gg-chat-panel hidden role="dialog" aria-label="{{ __('ui.chat_team') }}"
                 class="fixed inset-x-0 bottom-0 z-50 flex h-[88vh] flex-col overflow-hidden rounded-t-3xl bg-white shadow-e3 ring-1 ring-navy/10 sm:inset-x-auto sm:end-4 sm:w-[390px] sm:rounded-3xl lg:absolute lg:inset-x-auto lg:bottom-[4.5rem] lg:end-0 lg:h-[620px] lg:max-h-[calc(100vh-12rem)]">

            {{-- Header --}}
            <header class="gg-cover relative shrink-0 px-5 pb-5 pt-5 text-white">
                <div class="flex items-center gap-3">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-xl font-display text-base font-extrabold text-navy" style="background-image: var(--gg-brass)" aria-hidden="true">GG</span>
                    <div class="min-w-0 flex-1">
                        <p class="font-display text-base font-extrabold leading-tight">{{ __('ui.chat_team') }}</p>
                        <p class="mt-0.5 text-xs text-slate-200">{{ __('ui.chat_replies') }}</p>
                    </div>
                    <button type="button" data-gg-chat-close aria-label="{{ __('ui.close') }}"
                            class="-me-2 grid h-11 w-11 shrink-0 place-items-center rounded-full text-white transition hover:bg-white/15">
                        <x-icon name="x" class="h-5 w-5" />
                    </button>
                </div>
            </header>

            {{-- Form view --}}
            <div data-gg-chat-view="form" class="gg-chat-scroll flex-1 overflow-y-auto">
                <div class="p-5">
                    <p class="max-w-[90%] rounded-2xl rounded-bl-sm bg-ice px-4 py-3 text-[15px] leading-relaxed text-navy">{{ __('ui.chat_opening') }}</p>

                    <div class="mt-4 grid grid-cols-2 gap-2">
                        @foreach ([['chat_chip_study', 'graduation'], ['chat_chip_work', 'briefcase'], ['chat_chip_eligibility', 'target'], ['chat_chip_case', 'passport']] as [$chip, $icon])
                            <button type="button" data-gg-chip="{{ __('ui.' . $chip) }}" aria-pressed="false"
                                    class="gg-chip flex min-h-[48px] items-center gap-2.5 rounded-xl border border-line bg-white px-3 text-start text-[13px] font-semibold leading-tight text-navy transition hover:border-royal">
                                <x-icon :name="$icon" class="h-5 w-5 shrink-0 text-royal" />
                                {{ __('ui.' . $chip) }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="perforation"></div>

                <form data-gg-chat-start class="space-y-4 p-5">
                    <div>
                        <label for="gg-chat-name" class="mb-1.5 block text-sm font-semibold text-navy">{{ __('ui.chat_name') }}</label>
                        <input id="gg-chat-name" name="name" required maxlength="120" autocomplete="name" placeholder="{{ __('ui.chat_name_placeholder') }}" class="field-input">
                    </div>
                    <div>
                        <label for="gg-chat-phone" class="mb-1.5 block text-sm font-semibold text-navy">{{ __('ui.chat_phone') }}</label>
                        <input id="gg-chat-phone" name="phone" type="tel" required maxlength="32" autocomplete="tel" placeholder="{{ __('ui.chat_phone_placeholder') }}" class="field-input">
                    </div>
                    <div>
                        <label for="gg-chat-message" class="mb-1.5 block text-sm font-semibold text-navy">{{ __('ui.chat_message') }}</label>
                        <textarea id="gg-chat-message" name="message" required maxlength="2000" rows="2" data-gg-first-message
                                  placeholder="{{ __('ui.chat_message_placeholder') }}" class="field-input resize-none"></textarea>
                    </div>
                    <div class="sr-only" aria-hidden="true">
                        <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>
                    <input type="hidden" name="started_from" data-gg-started-from>
                    <p data-gg-chat-error hidden role="alert" class="text-sm font-medium text-rose-700"></p>
                    <button type="submit" class="btn-primary w-full">
                        {{ __('ui.chat_start') }}
                        <x-icon name="send" class="h-4 w-4 rtl-flip" />
                    </button>
                    <p class="text-center text-xs leading-snug text-muted">{{ __('ui.chat_privacy') }}</p>
                </form>
            </div>

            {{-- Thread view --}}
            <div data-gg-chat-view="thread" hidden class="flex flex-1 flex-col overflow-hidden">
                <div data-gg-thread class="gg-chat-scroll flex-1 space-y-3 overflow-y-auto p-5" aria-live="polite"></div>
                <button type="button" data-gg-chat-restart hidden class="btn-primary m-4">{{ __('ui.chat_restart') }}</button>
                <form data-gg-chat-send class="border-t border-line p-3">
                    <div class="flex items-end gap-2">
                        <textarea data-gg-send-body rows="1" aria-label="{{ __('ui.chat_input_placeholder') }}" maxlength="2000" placeholder="{{ __('ui.chat_input_placeholder') }}"
                                  class="max-h-28 min-h-[44px] flex-1 resize-none rounded-2xl border border-line bg-marble px-3.5 py-3 text-sm text-ink focus:border-royal focus:outline-none"></textarea>
                        <button type="submit" aria-label="{{ __('ui.chat_send') }}"
                                class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-royal text-white transition hover:brightness-110">
                            <x-icon name="send" class="h-4 w-4 rtl-flip" />
                        </button>
                    </div>
                    <p data-gg-chat-send-error hidden role="alert" class="mt-1 text-sm font-medium text-rose-700"></p>
                </form>
            </div>
        </section>

        {{-- Bubble templates (kept in <template> so Tailwind sees the classes) --}}
        <template data-gg-chat-tpl="visitor">
            <div class="flex justify-end">
                <div class="max-w-[82%] rounded-2xl rounded-br-sm bg-royal px-3.5 py-2 text-sm leading-snug text-white">
                    <p class="break-words whitespace-pre-line" data-body></p>
                    <span class="mt-1 flex items-center justify-end gap-1 text-[11px] text-white/80">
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
                    <span class="mt-1 block text-[11px] text-muted" data-time></span>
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
