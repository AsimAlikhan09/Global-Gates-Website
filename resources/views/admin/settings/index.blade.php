@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
    <x-admin.form :action="route('admin.settings.update')" :back="route('admin.dashboard')" update save="Save settings">
        <div class="grid gap-4 sm:grid-cols-2">
            <x-admin.field name="company_name" label="Company name" :value="$settings['company_name']" required maxlength="120" />
            <x-admin.field name="license_number" label="Licence number" :value="$settings['license_number']" required maxlength="120" hint="Shown in the footer and on the contact page." />
            <x-admin.field name="phone" label="Phone" type="tel" :value="$settings['phone']" required maxlength="32" />
            <x-admin.field name="whatsapp" label="WhatsApp number" type="tel" :value="$settings['whatsapp']" required maxlength="32" hint="With the country code, for example 923001234567." />
            <x-admin.field name="email" label="Email" type="email" :value="$settings['email']" required maxlength="190" />
            <x-admin.field name="address" label="Office address" :value="$settings['address']" required maxlength="255" />
        </div>
    </x-admin.form>
@endsection
