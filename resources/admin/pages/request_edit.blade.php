@extends('layouts.app')

@section('content')
    <div class="flex h-screen">
        @include('layouts.sidebar')

        <div class="flex-1 overflow-auto">
            @include('admin.partials.top-header', ['title' => 'Edit Request', 'subtitle' => 'Modify request details'])

            <div class="p-6">
                <div class="bg-white rounded-lg border border-gray-200 p-6 max-w-3xl">
                    <form action="{{ route('admin.pages.requests.update', $request->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-4">
                            <label class="block text-sm text-gray-700">Status</label>
                            <select name="status" class="w-full border p-2 rounded mt-1">
                                @foreach(['Pending','Approved','Rejected'] as $s)
                                    <option value="{{ $s }}" @if($request->status === $s) selected @endif>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex gap-3">
                            <a href="{{ route('admin.pages.requests.show', $request->id) }}" class="bg-gray-200 text-gray-800 px-4 py-2 rounded">Back</a>
                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save Status</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
