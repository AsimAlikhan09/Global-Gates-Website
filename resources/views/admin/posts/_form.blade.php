<div class="grid gap-8 xl:grid-cols-[minmax(0,1fr)_20rem]">
    <div class="space-y-4">
        <x-admin.field name="title" label="Title" :value="$post?->title" required maxlength="200" class="!h-14 font-display !text-xl font-bold" />
        <x-admin.field name="excerpt" label="Introduction" rows="2" :value="$post?->excerpt" maxlength="500" hint="One or two lines. Shown on the blog page and under the title." />

        {{-- Writes plain, clean HTML. The server removes anything unsafe. --}}
        <div x-data="articleEditor()">
            <span class="ctl-label" id="body-label">Article</span>
            <div class="editor @error('body') editor-bad @enderror">
                <div class="editor-bar" role="toolbar" aria-label="Formatting" @mousedown.prevent>
                    <button type="button" @click="block('p')">Text</button>
                    <button type="button" @click="block('h2')" class="font-bold">Heading</button>
                    <button type="button" @click="block('h3')" class="font-semibold">Subheading</button>
                    <button type="button" @click="run('bold')" class="font-bold" aria-label="Bold">B</button>
                    <button type="button" @click="run('italic')" class="italic" aria-label="Italic">I</button>
                    <button type="button" @click="run('insertUnorderedList')">Bullets</button>
                    <button type="button" @click="run('insertOrderedList')">Numbers</button>
                    <button type="button" @click="block('blockquote')">Quote</button>
                    <button type="button" @click="link()">Link</button>
                    <button type="button" @click="toggle()" class="ms-auto" x-text="source ? 'Back to editor' : 'HTML'">HTML</button>
                </div>
                <div x-ref="page" x-show="! source" contenteditable="true" role="textbox" aria-multiline="true" aria-labelledby="body-label" class="editor-page prose-gg" @input="sync()" @paste.prevent="paste($event)"></div>
                <textarea x-ref="html" x-show="source" x-cloak name="body" aria-label="Article HTML" rows="18" class="editor-html" @input="count()">{{ old('body', $post?->body) }}</textarea>
            </div>
            <p class="mt-1.5 text-sm text-muted"><span x-text="words"></span> words, about <span x-text="Math.max(1, Math.ceil(words / 200))"></span> min to read</p>
            @error('body')<p class="mt-1 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="space-y-5">
        <div>
            <x-admin.field name="published_at" label="Publish on" type="datetime-local" :value="$post?->published_at?->timezone('Asia/Karachi')->format('Y-m-d\TH:i')" hint="Pakistan time. Empty keeps it a draft, a later date publishes it by itself." />
            <button type="button" class="mt-1 min-h-[36px] text-sm font-semibold text-royal hover:underline" onclick="document.getElementById('published_at').value = '{{ now('Asia/Karachi')->format('Y-m-d\TH:i') }}'">Publish now</button>
        </div>
        <x-admin.field name="category" label="Category" :value="$post?->category" maxlength="60" list="post-categories" placeholder="Documents" />
        <datalist id="post-categories">@foreach ($categories as $category)<option value="{{ $category }}">@endforeach</datalist>
        <x-admin.field name="author" label="Author" :value="$post?->meta['author'] ?? auth()->user()->name" maxlength="100" />
        <x-admin.field name="slug" label="Web address" :value="$post?->slug" maxlength="200" hint="Empty makes one from the title." />
        <x-admin.picture name="cover" label="Cover picture" :current="$post?->cover" hint="JPG, PNG or WebP, up to 5 MB, at least 800 wide." />
        <fieldset>
            <legend class="ctl-label">Or use a destination photo</legend>
            <x-admin.scenes :value="$post?->meta['scene'] ?? null" none="Auto" />
        </fieldset>
    </div>
</div>
<x-admin.seo :model="$post" :path="'blog/'.($post?->slug ?? 'your-article')" from="title" />

@push('scripts')
    <script>
        function articleEditor() {
            return {
                source: false, words: 0,
                init() { this.$refs.page.innerHTML = this.$refs.html.value; document.execCommand('defaultParagraphSeparator', false, 'p'); this.count(); },
                run(command, value) { this.$refs.page.focus(); document.execCommand(command, false, value); this.sync(); },
                block(tag) { this.run('formatBlock', '<' + tag + '>'); },
                link() { var url = window.prompt('Link address', 'https://'); if (url) this.run('createLink', url); },
                paste(e) {
                    var html = e.clipboardData.getData('text/html');
                    if (! html) { document.execCommand('insertText', false, e.clipboardData.getData('text/plain')); return; }
                    var box = new DOMParser().parseFromString(html, 'text/html').body;
                    box.querySelectorAll('script, style, meta, link, title').forEach(function (n) { n.remove(); });
                    box.querySelectorAll('*').forEach(function (n) { Array.from(n.attributes).forEach(function (a) { if (a.name !== 'href') n.removeAttribute(a.name); }); });
                    document.execCommand('insertHTML', false, box.innerHTML);
                },
                toggle() { if (this.source) this.$refs.page.innerHTML = this.$refs.html.value; else this.sync(); this.source = ! this.source; },
                sync() { this.$refs.html.value = this.$refs.page.innerText.trim() ? this.$refs.page.innerHTML : ''; this.count(); },
                count() { var text = this.$refs.html.value.replace(/<[^>]*>/g, ' ').trim(); this.words = text ? text.split(/\s+/).length : 0; },
            };
        }
    </script>
@endpush
