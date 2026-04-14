<x-app-layout>
    <div class="p-6">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <h1 class="text-2xl font-bold">Barcode Labels</h1>

            <form method="GET"
                  action="{{ url('/assets/search/code') }}"
                  onsubmit="event.preventDefault(); window.location.href='{{ url('/assets/search/code') }}/' + document.getElementById('codeSearch').value;"
                  class="flex items-center gap-3">
                <input
                    id="codeSearch"
                    type="text"
                    placeholder="Enter barcode or asset code"
                    class="border rounded px-4 py-3 text-sm w-80"
                >
                <button
                    type="submit"
                    class="bg-blue-600 text-white px-4 py-3 rounded text-sm"
                >
                    Search Code
                </button>
            </form>

            <form method="GET" action="{{ route('qr.scanner') }}" class="flex items-center gap-3">
                <label class="text-sm font-medium">Label Size:</label>
                <select name="size" class="border rounded px-3 py-3 text-sm">
                    <option value="2x1" {{ request('size') === '2x1' ? 'selected' : '' }}>2in x 1in</option>
                    <option value="3x1.5" {{ request('size', '3x1.5') === '3x1.5' ? 'selected' : '' }}>3in x 1.5in</option>
                    <option value="4x2" {{ request('size') === '4x2' ? 'selected' : '' }}>4in x 2in</option>
                </select>
                <button
                    type="submit"
                    class="bg-blue-600 text-white px-4 py-3 rounded text-sm"
                >
                    Apply
                </button>
            </form>
        </div>

        <form method="GET" action="{{ route('barcode.bulk.print') }}" target="_blank">
            <input type="hidden" name="size" value="{{ request('size', '3x1.5') }}">

            <div class="mb-4 flex gap-3">
                <button
                    type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm"
                >
                    Print Selected
                </button>
            </div>

         @if($assets->isEmpty())
    <p class="text-gray-600">No assets found.</p>
@else
    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8 items-start">
                        <div class="border rounded bg-white p-5 flex flex-col justify-between min-h-[280px] shadow-sm">
                            <div class="flex justify-between items-start mb-3">
                                <div class="w-full pr-3">
                                    <h2 class="font-bold text-2xl leading-tight text-center">
                                        {{ $asset->asset_name }}
                                    </h2>
                                    <p class="text-base text-gray-600 text-center mt-1">
                                        {{ $asset->asset_code }}
                                    </p>
                                </div>

                                <input type="checkbox" name="ids[]" value="{{ $asset->id }}" class="mt-1">
                            </div>

                            <div class="flex flex-col items-center justify-center flex-1">
                                <div class="flex justify-center items-center w-full">
                                    {!! DNS1D::getBarcodeHTML($asset->barcode_value ?? $asset->asset_code, 'C128', 2.2, 70) !!}
                                </div>

                                <div class="mt-3 text-center font-mono text-2xl tracking-widest font-semibold">
                                    {{ $asset->barcode_value ?? $asset->asset_code }}
                                </div>
                            </div>

                            <div class="flex justify-center gap-2 mt-4">
                                <a href="{{ route('barcode.single.print', ['asset' => $asset->id, 'size' => request('size', '3x1.5')]) }}"
                                   target="_blank"
                                   class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded text-sm">
                                    Print This
                                </a>

                                <a href="{{ route('assets.search.code', ['code' => $asset->barcode_value ?? $asset->asset_code]) }}"
                                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                                    Open Record
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </form>
    </div>
</x-app-layout>