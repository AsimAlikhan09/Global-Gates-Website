@extends('layouts.admin')

@section('title', 'Edit '.$lead->name)

@section('content')
    <x-admin.form :action="route('admin.leads.update', $lead)" :back="route('admin.leads.show', $lead)" update>
        @include('admin.leads._form')
    </x-admin.form>
    @can('manage-office')
        <form method="POST" action="{{ route('admin.leads.destroy', $lead) }}" class="mt-4" onsubmit="return confirm('Archive this lead? It leaves every list and report.')">
            @csrf
            @method('DELETE')
            <button class="min-h-[44px] text-sm font-semibold text-rose-700 hover:underline">Archive this lead</button>
        </form>
    @endcan
@endsection
