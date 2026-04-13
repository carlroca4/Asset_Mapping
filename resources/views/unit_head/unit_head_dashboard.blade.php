@extends('layouts.app')

@section('content')
    <div class="flex h-screen">
        @include('layouts.sidebar_user')

        <div class="flex-1 overflow-auto">
            @include('admin.partials.top-header', ['title' => ''])

            <div style="padding:24px;font-family:Arial,Helvetica,sans-serif;">
        @php $user = auth()->user(); @endphp

        <h1 style="font-size:20px;margin-bottom:12px;">User Account</h1>

        <div style="margin-bottom:16px;">
            <strong>Employee Number:</strong> {{ $user->employee_number ?? 'N/A' }}<br>
            <strong>Name:</strong> {{ ($user->first_name ?? '') . ' ' . ($user->last_name ?? '') }}<br>
            <strong>Department:</strong> {{ $user->department ?? 'N/A' }}<br>
            <strong>Email:</strong> {{ $user->email ?? 'N/A' }}<br>
            <strong>Role:</strong> {{ $user->role ?? 'N/A' }}<br>
        </div>

        <div>
            <h2 style="font-size:16px;margin-bottom:8px;">QR Code</h2>
            @if(!empty($user->qr_code_path))
                <img src="{{ asset('storage/' . $user->qr_code_path) }}" alt="QR Code" style="max-width:320px;border:1px solid #ddd;padding:8px;background:#fff;" />
            @else
                <div style="width:320px;height:320px;border:1px dashed #ccc;display:flex;align-items:center;justify-content:center;color:#666;">No QR code available</div>
            @endif
        </div>
    </div>
@endsection
