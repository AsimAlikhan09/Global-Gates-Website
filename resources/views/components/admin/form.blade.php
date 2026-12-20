@props(['action', 'back', 'update' => false, 'delete' => null, 'deleteLabel' => 'Delete', 'save' => 'Save', 'files' => false])
{{-- The frame of every create and edit page. --}}
<form method="POST" action="{{ $action }}" @if ($files) enctype="multipart/form-data" @endif {{ $attributes->class(['panel max-w-4xl p-5 sm:p-8']) }}>
    @csrf
    @if ($update) @method('PUT') @endif
    {{ $slot }}
    <div class="mt-7 flex flex-wrap gap-3 border-t border-line pt-6">
        <button class="abtn abtn-primary">{{ $save }}</button>
        <a href="{{ $back }}" class="abtn abtn-quiet">Cancel</a>
        {{ $actions ?? '' }}
    </div>
</form>
@if ($delete)
    <form method="POST" action="{{ $delete }}" class="mt-4" onsubmit="return confirm('{{ $deleteLabel }}? This cannot be undone.')">
        @csrf
        @method('DELETE')
        <button class="min-h-[44px] text-sm font-semibold text-rose-700 hover:underline">{{ $deleteLabel }}</button>
    </form>
@endif
