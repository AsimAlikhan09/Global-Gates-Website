@extends('layouts.admin')

@section('title', 'New eligibility form')

@section('content')
    <x-admin.form :action="route('admin.eligibility-forms.store')" :back="route('admin.eligibility-forms.index')">
        @include('admin.eligibility-forms._form', ['form' => null])
    </x-admin.form>
@endsection
