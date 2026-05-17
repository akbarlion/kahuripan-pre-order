<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-semibold">Katalog Produk</h1>
    </x-slot>

    <div class="mx-auto max-w-[1400px] px-4 sm:px-6 lg:px-8 mt-6">
        @if($products->isEmpty())
            <p class="text-center text-slate-500 py-20">Belum ada produk tersedia.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden flex flex-col">
                        @if($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->product_name }}"
                                 class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-slate-100 flex items-center justify-center text-slate-400 text-sm">
                                No Image
                            </div>
                        @endif

                        <div class="p-4 flex flex-col flex-1">
                            <h2 class="font-semibold text-lg leading-tight">{{ $product->product_name }}</h2>
                            <p class="text-slate-500 text-sm mt-1 flex-1 line-clamp-2">{{ $product->description }}</p>

                            <div class="mt-3 flex items-center justify-between">
                                <span class="text-slate-700 font-bold">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                    <span class="text-xs font-normal text-slate-400">/ {{ $product->unit }}</span>
                                </span>
                                <span class="text-xs {{ $product->stock > 0 ? 'text-green-600' : 'text-red-500' }}">
                                    {{ $product->stock > 0 ? 'Tersedia' : 'Habis' }}
                                </span>
                            </div>

                            <button class="mt-4 w-full bg-slate-900 text-white text-sm py-2 rounded-xl hover:bg-slate-700 transition
                                           disabled:opacity-50 disabled:cursor-not-allowed"
                                    {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                Pre-Order
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
