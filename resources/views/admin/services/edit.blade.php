@extends('layouts.admin')

@section('title', $service->name)

@section('content')
    <x-admin.form :action="route('admin.services.update', $service)" :back="route('admin.services.index')" update :delete="route('admin.services.destroy', $service)" delete-label="Delete service and its packages">
        @include('admin.services._form')
        <x-slot:actions>@if ($service->is_active)<a href="{{ route('services.show', $service->slug) }}" target="_blank" rel="noopener" class="abtn abtn-quiet">View on website</a>@endif</x-slot:actions>
    </x-admin.form>
@endsection
