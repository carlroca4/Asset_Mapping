@extends('layouts.app')

@section('content')
    <div class="flex h-screen">
        @include('layouts.sidebar')

        <div class="flex-1 overflow-auto">
            @include('admin.partials.top-header', ['title' => 'Dashboard'])

            <div class="p-6">
                <!-- dashboard content goes here -->
            </div>
        </div>
    </div>
@endsection
