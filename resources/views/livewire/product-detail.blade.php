<div class="bg-white">
    <div class="pt-6">
        <nav aria-label="Breadcrumb">
            <ol role="list" class="mx-auto flex max-w-2xl items-center space-x-2 px-4 sm:px-6 lg:max-w-7xl lg:px-8">
                <li>
                    <div class="flex items-center">
                        <a href="{{ route('products.index', ['category' => $product->category->id]) }}" class="mr-2 text-sm font-medium text-gray-900">{{ $product->category->name }}</a>
                        <svg width="16" height="20" viewBox="0 0 16 20" fill="currentColor" class="h-5 w-4 text-gray-300">
                            <path d="M5.697 4.34L8.98 16.532h1.327L7.025 4.341H5.697z" />
                        </svg>
                    </div>
                </li>
                <li class="text-sm">
                    <span class="font-medium text-gray-500">{{ $product->name }}</span>
                </li>
            </ol>
        </nav>

        <!-- Image gallery -->
        <div class="mx-auto mt-6 max-w-2xl sm:px-6 lg:grid lg:max-w-7xl lg:grid-cols-3 lg:gap-x-8 lg:px-8">
            @if($product->images)
                @php $images = is_array($product->images) ? $product->images : json_decode($product->images, true); @endphp
                <div class="aspect-h-4 aspect-w-3 overflow-hidden rounded-lg bg-gray-100 flex items-center justify-center border border-gray-200 mb-4 lg:mb-0">
                    @if(isset($images[0]) && file_exists(public_path('storage/products/' . $images[0])))
                        <img src="{{ asset('storage/' . (Str::startsWith($images[0], 'products/') ? $images[0] : 'products/' . $images[0])) }}" alt="{{ $product->name }}" class="h-full w-full object-cover object-center transition-transform duration-200 hover:scale-105">
                    @else
                        <svg class="w-16 h-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18v18H3V3zm3 3h12v12H6V6z" />
                        </svg>
                    @endif
                </div>
                @if(isset($images[1]))
                    <div class="aspect-h-2 aspect-w-3 overflow-hidden rounded-lg bg-gray-100 flex items-center justify-center border border-gray-200 mb-4 lg:mb-0">
                        @if(file_exists(public_path('storage/products/' . $images[1])))
                            <img src="{{ asset('storage/' . (Str::startsWith($images[1], 'products/') ? $images[1] : 'products/' . $images[1])) }}" alt="{{ $product->name }}" class="h-full w-full object-cover object-center transition-transform duration-200 hover:scale-105">
                        @else
                            <svg class="w-16 h-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18v18H3V3zm3 3h12v12H6V6z" />
                            </svg>
                        @endif
                        </div>
                @endif
                        @if(isset($images[2]))
                    <div class="aspect-h-2 aspect-w-3 overflow-hidden rounded-lg bg-gray-100 flex items-center justify-center border border-gray-200 mb-4 lg:mb-0">
                        @if(file_exists(public_path('storage/products/' . $images[2])))
                            <img src="{{ asset('storage/' . (Str::startsWith($images[2], 'products/') ? $images[2] : 'products/' . $images[2])) }}" alt="{{ $product->name }}" class="h-full w-full object-cover object-center transition-transform duration-200 hover:scale-105">
                        @else
                            <svg class="w-16 h-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18v18H3V3zm3 3h12v12H6V6z" />
                            </svg>
                        @endif
                    </div>
                @endif
                @if(isset($images[3]))
                    <div class="aspect-h-5 aspect-w-4 lg:aspect-h-4 lg:aspect-w-3 sm:overflow-hidden sm:rounded-lg bg-gray-100 flex items-center justify-center border border-gray-200">
                        @if(file_exists(public_path('storage/products/' . $images[3])))
                            <img src="{{ asset('storage/' . (Str::startsWith($images[3], 'products/') ? $images[3] : 'products/' . $images[3])) }}" alt="{{ $product->name }}" class="h-full w-full object-cover object-center transition-transform duration-200 hover:scale-105">
                        @else
                            <svg class="w-16 h-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18v18H3V3zm3 3h12v12H6V6z" />
                            </svg>
                        @endif
                    </div>
                @endif
            @endif
        </div>

        <!-- Product info -->
        <div class="mx-auto max-w-2xl px-4 pb-16 pt-10 sm:px-6 lg:grid lg:max-w-7xl lg:grid-cols-3 lg:grid-rows-[auto,auto,1fr] lg:gap-x-8 lg:px-8 lg:pb-24 lg:pt-16">
            <div class="lg:col-span-2 lg:border-r lg:border-gray-200 lg:pr-8">
                <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">{{ $product->name }}</h1>
            </div>

            <!-- Options -->
            <div class="mt-4 lg:row-span-3 lg:mt-0">
                <h2 class="sr-only">Product information</h2>
                <p class="text-3xl tracking-tight text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                <!-- Stock status -->
                <div class="mt-6">
                    <h3 class="sr-only">Stock status</h3>
                    @if($product->isInStock())
                        <div class="flex items-center">
                            <svg class="h-5 w-5 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <p class="ml-2 text-sm text-green-600">In stock ({{ $product->stock }} available)</p>
                        </div>
                    @else
                        <div class="flex items-center">
                            <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                            <p class="ml-2 text-sm text-red-600">Out of stock</p>
                        </div>
                    @endif
                </div>

                @if($product->isInStock())
                    <div class="mt-10">
                        <!-- Quantity -->
                        <div class="mt-4">
                            <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity</label>
                            <div class="mt-1 flex rounded-md shadow-sm">
                                <button wire:click="decrementQuantity" type="button" class="relative inline-flex items-center rounded-l-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:z-10 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                    <span class="sr-only">Decrease quantity</span>
                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                                <div class="relative flex flex-grow items-stretch focus-within:z-10">
                                    <input type="number" wire:model="quantity" min="1" max="{{ $product->stock }}" class="block w-full rounded-none border-gray-300 text-center focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                </div>
                                <button wire:click="incrementQuantity" type="button" class="relative -ml-px inline-flex items-center rounded-r-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:z-10 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                    <span class="sr-only">Increase quantity</span>
                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <button wire:click="addToCart" class="mt-10 flex w-full items-center justify-center rounded-md border border-transparent bg-indigo-600 px-8 py-3 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Add to cart</button>
                    </div>
                @endif
            </div>

            <div class="py-10 lg:col-span-2 lg:col-start-1 lg:border-r lg:border-gray-200 lg:pb-16 lg:pr-8 lg:pt-6">
                <!-- Description -->
                <div>
                    <h3 class="sr-only">Description</h3>
                    <div class="space-y-6">
                        <p class="text-base text-gray-900">{{ $product->description }}</p>
                    </div>
                </div>

                <!-- Details -->
                <div class="mt-10">
                    <h3 class="text-sm font-medium text-gray-900">Details</h3>
                    <div class="mt-4">
                        <ul role="list" class="list-disc space-y-2 pl-4 text-sm">
                            <li class="text-gray-400"><span class="text-gray-600">Gender: {{ ucfirst($product->gender) }}</span></li>
                            <li class="text-gray-400"><span class="text-gray-600">Size: {{ $product->size }}</span></li>
                            <li class="text-gray-400"><span class="text-gray-600">SKU: {{ $product->sku }}</span></li>
                        </ul>
                    </div>
                </div>

                <!-- Ingredients -->
                @if($product->ingredients)
                    <div class="mt-10">
                        <h2 class="text-sm font-medium text-gray-900">Ingredients</h2>
                        <div class="mt-4 space-y-6">
                            <p class="text-sm text-gray-600">{{ $product->ingredients }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Related products -->
        <div class="mx-auto max-w-2xl px-4 py-16 sm:px-6 lg:max-w-7xl lg:px-8">
            <h2 class="text-2xl font-bold tracking-tight text-gray-900">Related Products</h2>

            <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
                @foreach($relatedProducts as $relatedProduct)
                    <div class="group relative">
                        <div class="aspect-h-1 aspect-w-1 w-full overflow-hidden rounded-lg bg-gray-200">
                            @if($relatedProduct->images)
                                @php
                                    if (is_array($relatedProduct->images)) {
                                        $images = $relatedProduct->images;
                                    } elseif (is_string($relatedProduct->images)) {
                                        $images = json_decode($relatedProduct->images, true) ?? [];
                                    } else {
                                        $images = [];
                                    }
                                @endphp
                                @if(!empty($images))
                                <img src="{{ asset('storage/' . (Str::startsWith($images[0], 'products/') ? $images[0] : 'products/' . $images[0])) }}" alt="{{ $relatedProduct->name }}" class="h-full w-full object-cover object-center group-hover:opacity-75">
                                @endif
                            @endif
                            @if(!$relatedProduct->isInStock())
                                <div class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded">
                                    Out of Stock
                                </div>
                            @endif
                        </div>
                        <div class="mt-4 flex justify-between">
                            <div>
                                <h3 class="text-sm text-gray-700">
                                    <a href="{{ route('products.show', $relatedProduct) }}">
                                        <span aria-hidden="true" class="absolute inset-0"></span>
                                        {{ $relatedProduct->name }}
                                    </a>
                                </h3>
                                <p class="mt-1 text-sm text-gray-500">{{ $relatedProduct->category->name }}</p>
                            </div>
                            <p class="text-sm font-medium text-gray-900">Rp {{ number_format($relatedProduct->price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>