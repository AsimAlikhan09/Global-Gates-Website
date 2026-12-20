@extends('layouts.admin')

@section('title', 'Edit eligibility form')

@section('content')
    <x-admin.form :action="route('admin.eligibility-forms.update', $form)" :back="route('admin.eligibility-forms.index')" update :delete="route('admin.eligibility-forms.destroy', $form)" delete-label="Delete form">
        @include('admin.eligibility-forms._form')
    </x-admin.form>
@endsection
