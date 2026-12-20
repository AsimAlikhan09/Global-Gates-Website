@props(['value' => null, 'none' => null])
<div class="flex flex-wrap gap-3">
    @if ($none)<label class="pick pick-photo text-sm font-semibold"><input type="radio" name="scene" value="" @checked(! old('scene', $value))>{{ $none }}</label>@endif
    @foreach (\App\Enums\Scene::cases() as $scene)
        <label class="pick pick-photo" title="{{ Str::headline($scene->name) }}"><input type="radio" name="scene" value="{{ $scene->value }}" aria-label="{{ Str::headline($scene->name) }}" @checked(old('scene', $value) === $scene->value)><x-site.gate :scene="$scene->value" class="h-full w-full" /></label>
    @endforeach
</div>
@error('scene')<p class="mt-1.5 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
