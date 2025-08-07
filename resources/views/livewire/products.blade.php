<div class="bg-white">
    <div>
        <!-- Mobile filter dialog -->
        <div x-data="{ open: false }" @keydown.window.escape="open = false">
            <div x-show="open" class="relative z-40 lg:hidden" x-description="Off-canvas filters for mobile, show/hide based on off-canvas filters state." x-ref="dialog" aria-modal="true">
                <div x-show="open" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-black bg-opacity-25"></div>

                <div class="fixed inset-0 z-40 flex">
                    <div x-show="open" x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="relative ml-auto flex h-full w-full max-w-xs flex-col overflow-y-auto bg-white py-4 pb-12 shadow-xl">
                        <div class="flex items-center justify-between px-4">
                            <h2 class="text-lg font-medium text-gray-900">Filters</h2>
                            <button type="button" class="-mr-2 flex h-10 w-10 items-center justify-center rounded-md bg-white p-2 text-gray-400" @click="open = false">
                                <span class="sr-only">Close menu</span>
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Filters -->
                        <form class="mt-4 border-t border-gray-200">
                            <!-- Categories -->
                            <div class="border-t border-gray-200 px-4 py-6">
                                <h3 class="-mx-2 -my-3 flow-root">
                                    <button type="button" class="flex w-full items-center justify-between bg-white px-2 py-3 text-gray-400 hover:text-gray-500" aria-controls="filter-section-mobile-0" aria-expanded="false">
                                        <span class="font-medium text-gray-900">Categories</span>
                                    </button>
                                </h3>
                                <div class="pt-6" id="filter-section-mobile-0">
                                    <div class="space-y-6">
                                        @foreach($categories as $cat)
                                            <div class="flex items-center">
                                                <input wire:model.live="category" value="{{ $cat->id }}" type="radio" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                                <label class="ml-3 min-w-0 flex-1 text-gray-500">{{ $cat->name }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <!-- Gender -->
                            <div class="border-t border-gray-200 px-4 py-6">
                                <h3 class="-mx-2 -my-3 flow-root">
                                    <button type="button" class="flex w-full items-center justify-between bg-white px-2 py-3 text-gray-400 hover:text-gray-500" aria-controls="filter-section-mobile-1" aria-expanded="false">
                                        <span class="font-medium text-gray-900">Gender</span>
                                    </button>
                                </h3>
                                <div class="pt-6" id="filter-section-mobile-1">
                                    <div class="space-y-6">
                                        <div class="flex items-center">
                                            <input wire:model.live="gender" value="male" type="radio" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                            <label class="ml-3 min-w-0 flex-1 text-gray-500">Male</label>
                                        </div>
                                        <div class="flex items-center">
                                            <input wire:model.live="gender" value="female" type="radio" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                            <label class="ml-3 min-w-0 flex-1 text-gray-500">Female</label>
                                        </div>
                                        <div class="flex items-center">
                                            <input wire:model.live="gender" value="unisex" type="radio" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                            <label class="ml-3 min-w-0 flex-1 text-gray-500">Unisex</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Price -->
                            <div class="border-t border-gray-200 px-4 py-6">
                                <h3 class="-mx-2 -my-3 flow-root">
                                    <button type="button" class="flex w-full items-center justify-between bg-white px-2 py-3 text-gray-400 hover:text-gray-500" aria-controls="filter-section-mobile-2" aria-expanded="false">
                                        <span class="font-medium text-gray-900">Price</span>
                                    </button>
                                </h3>
                                <div class="pt-6" id="filter-section-mobile-2">
                                    <div class="space-y-4">
                                        <div class="flex items-center space-x-2">
                                            <input wire:model.live.debounce.500ms="minPrice" type="number" min="{{ $minProductPrice }}" max="{{ $maxProductPrice }}" placeholder="Min" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            <span class="text-gray-500">to</span>
                                            <input wire:model.live.debounce.500ms="maxPrice" type="number" min="{{ $minProductPrice }}" max="{{ $maxProductPrice }}" placeholder="Max" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex items-baseline justify-between border-b border-gray-200 pb-6 pt-24">
                <h1 class="text-4xl font-bold tracking-tight text-gray-900">Products</h1>

                <div class="flex items-center">
                    <div class="relative inline-block text-left">
                        <select wire:model.live="sort" class="rounded-md border-gray-300 py-1.5 text-base font-medium text-gray-700 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="">Sort By</option>
                            <option value="price_asc">Price: Low to High</option>
                            <option value="price_desc">Price: High to Low</option>
                            <option value="newest">Newest</option>
                            <option value="name_asc">Name</option>
                        </select>
                    </div>

                    <button type="button" class="ml-4 -m-2 p-2 text-gray-400 hover:text-gray-500 sm:ml-6 lg:hidden" @click="open = true">
                        <span class="sr-only">Filters</span>
                        <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M2.628 1.601C5.028 1.206 7.49 1 10 1s4.973.206 7.372.601a.75.75 0 01.628.74v2.288a2.25 2.25 0 01-.659 1.59l-4.682 4.683a2.25 2.25 0 00-.659 1.59v3.037c0 .684-.31 1.33-.844 1.757l-1.937 1.55A.75.75 0 018 18.25v-5.757a2.25 2.25 0 00-.659-1.59L2.659 6.22A2.25 2.25 0 012 4.629V2.34a.75.75 0 01.628-.74z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </div>

            <section aria-labelledby="products-heading" class="pb-24 pt-6">
                <h2 id="products-heading" class="sr-only">Products</h2>

                <div class="grid grid-cols-1 gap-x-8 gap-y-10 lg:grid-cols-4">
                    <!-- Filters -->
                    <form class="hidden lg:block">
                        <!-- Search -->
                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-gray-900">Search</h3>
                            <div class="mt-4">
                                <input wire:model.live.debounce.500ms="search" type="text" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Search products...">
                            </div>
                        </div>

                        <!-- Categories -->
                        <div class="border-b border-gray-200 py-6">
                            <h3 class="text-lg font-medium text-gray-900">Categories</h3>
                            <div class="mt-4 space-y-4">
                                @foreach($categories as $cat)
                                    <div class="flex items-center">
                                        <input wire:model.live="category" value="{{ $cat->id }}" type="radio" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                        <label class="ml-3 text-sm text-gray-600">{{ $cat->name }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Gender -->
                        <div class="border-b border-gray-200 py-6">
                            <h3 class="text-lg font-medium text-gray-900">Gender</h3>
                            <div class="mt-4 space-y-4">
                                <div class="flex items-center">
                                    <input wire:model.live="gender" value="male" type="radio" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    <label class="ml-3 text-sm text-gray-600">Male</label>
                                </div>
                                <div class="flex items-center">
                                    <input wire:model.live="gender" value="female" type="radio" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    <label class="ml-3 text-sm text-gray-600">Female</label>
                                </div>
                                <div class="flex items-center">
                                    <input wire:model.live="gender" value="unisex" type="radio" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    <label class="ml-3 text-sm text-gray-600">Unisex</label>
                                </div>
                            </div>
                        </div>

                        <!-- Price -->
                        <div class="border-b border-gray-200 py-6">
                            <h3 class="text-lg font-medium text-gray-900">Price</h3>
                            <div class="mt-4 space-y-4">
                                <div class="flex items-center space-x-2">
                                    <input wire:model.live.debounce.500ms="minPrice" type="number" min="{{ $minProductPrice }}" max="{{ $maxProductPrice }}" placeholder="Min" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <span class="text-gray-500">to</span>
                                    <input wire:model.live.debounce.500ms="maxPrice" type="number" min="{{ $minProductPrice }}" max="{{ $maxProductPrice }}" placeholder="Max" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Product grid -->
                    <div class="lg:col-span-3">
                        <div class="grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3 xl:gap-x-8">
                            @forelse($products as $product)
                                <div class="group relative">
                                    <div class="aspect-h-1 aspect-w-1 w-full overflow-hidden rounded-lg bg-gray-200">
                                        @if($product->images)
                                            @php
                                                $images = is_array($product->images) ? $product->images : json_decode($product->images, true);
                                            @endphp
                                            <img src="{{ asset('storage/' . (Str::startsWith($images[0], 'products/') ? $images[0] : 'products/' . $images[0])) }}" alt="{{ $product->name }}" class="h-full w-full object-cover object-center group-hover:opacity-75">
                                        @endif
                                        @if(!$product->isInStock())
                                            <div class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded">
                                                Out of Stock
                                            </div>
                                        @endif
                                    </div>
                                    <div class="mt-4 flex justify-between">
                                        <div>
                                            <h3 class="text-sm text-gray-700">
                                                <a href="{{ route('products.show', $product) }}">
                                                    <span aria-hidden="true" class="absolute inset-0"></span>
                                                    {{ $product->name }}
                                                </a>
                                            </h3>
                                            <p class="mt-1 text-sm text-gray-500">{{ $product->category->name }}</p>
                                        </div>
                                        <p class="text-sm font-medium text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    </div>
                                    @if($product->isInStock())
                                        <button 
                                            wire:click="addToCart({{ $product->id }})"
                                            class="mt-4 w-full bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition-colors">
                                            Add to Cart
                                        </button>
                                    @endif
                                </div>
                            @empty
                                <div class="col-span-full text-center py-12">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">No products found</h3>
                                    <p class="mt-1 text-sm text-gray-500">Try adjusting your search or filter to find what you're looking for.</p>
                                </div>
                            @endforelse
                        </div>

                        <!-- Pagination -->
                        <div class="mt-8">
                            {{ $products->links() }}
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</div>