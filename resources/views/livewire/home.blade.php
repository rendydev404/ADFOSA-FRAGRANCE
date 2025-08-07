<div>
    <!-- Hero Section with Banner -->
    <div class="relative">
        <div class="swiper-container">
            <div class="swiper-wrapper">
                @foreach ($banners as $banner)
                    <div class="swiper-slide">
                        <div class="relative h-[500px] md:h-[600px] rounded-xl overflow-hidden shadow-lg">
                            <img src="{{ Storage::url(Str::startsWith($banner->image, 'banners/') ? $banner->image : 'banners/' . $banner->image) }}" alt="{{ $banner->title }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 scale-105 hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="text-center text-white px-4">
                                    <h2 class="text-3xl md:text-5xl font-bold mb-4 drop-shadow-lg">{{ $banner->title }}</h2>
                                    <p class="text-lg md:text-xl mb-8 drop-shadow">{{ $banner->description }}</p>
                                    <a href="{{ route('products.index') }}" class="inline-block bg-white text-indigo-700 px-8 py-3 rounded-full font-semibold shadow-lg hover:bg-indigo-50 hover:text-indigo-900 transition-colors text-lg">
                                        Shop Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>

    <!-- Categories Section -->
    <div class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                    Shop by Category
                </h2>
                <p class="mt-4 text-xl text-gray-500">
                    Find your perfect fragrance in our collections
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-y-10 gap-x-6 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
                @foreach ($categories as $category)
                    <a href="{{ route('products.index', ['category' => $category->id]) }}" class="group">
                        <div class="relative h-80 w-full overflow-hidden rounded-lg bg-white group-hover:opacity-75">
                            <img src="{{ Storage::url(Str::startsWith($category->image, 'categories/') ? $category->image : 'categories/' . $category->image) }}" alt="{{ $category->name }}" class="h-full w-full object-cover object-center">
                        </div>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">
                            {{ $category->name }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ $category->description }}
                        </p>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Featured Products Section -->
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                    Featured Products
                </h2>
                <p class="mt-4 text-xl text-gray-500">
                    Our most popular and best-selling fragrances
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-y-10 gap-x-6 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">
                @foreach ($featuredProducts as $product)
                    <div class="group relative">
                        <div class="relative h-80 w-full overflow-hidden rounded-lg bg-white group-hover:opacity-75">
                            @if($product->images)
                                @php
                                    if (is_array($product->images)) {
                                        $images = $product->images;
                                    } elseif (is_string($product->images)) {
                                        $images = json_decode($product->images, true) ?? [];
                                    } else {
                                        $images = [];
                                    }
                                @endphp
                                @if(!empty($images))
                                    <img src="{{ Storage::url(Str::startsWith($images[0], 'products/') ? $images[0] : 'products/' . $images[0]) }}" alt="{{ $product->name }}" class="h-full w-full object-cover object-center">
                                @endif
                            @endif
                            @if(!$product->isInStock())
                                <div class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded">
                                    Out of Stock
                                </div>
                            @endif
                        </div>
                        <div class="mt-4">
                            <h3 class="text-lg font-medium text-gray-900">
                                <a href="{{ route('products.show', $product) }}">
                                    {{ $product->name }}
                                </a>
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">{{ $product->category->name }}</p>
                            <p class="mt-1 text-lg font-medium text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            @if($product->isInStock())
                                <button 
                                    wire:click="addToCart({{ $product->id }})"
                                    class="mt-4 w-full bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition-colors">
                                    Add to Cart
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Why Choose Us Section -->
    <div class="bg-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
                    Why Choose Us
                </h2>
            </div>

            <div class="mt-10">
                <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="text-center">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-indigo-500 text-white mx-auto">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">100% Original</h3>
                        <p class="mt-2 text-base text-gray-500">
                            All our products are 100% original and authentic
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-indigo-500 text-white mx-auto">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">Fast Delivery</h3>
                        <p class="mt-2 text-base text-gray-500">
                            Quick and reliable shipping service
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-indigo-500 text-white mx-auto">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">Secure Payment</h3>
                        <p class="mt-2 text-base text-gray-500">
                            Safe and secure payment methods
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-indigo-500 text-white mx-auto">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">24/7 Support</h3>
                        <p class="mt-2 text-base text-gray-500">
                            Always ready to help you
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new Swiper('.swiper-container', {
                loop: true,
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                effect: 'slide',
                speed: 800,
            });
        });
    </script>
    @endpush

    @push('styles')
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <style>
        .swiper-container {
            border-radius: 1rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.15);
        }
        .swiper-pagination-bullet {
            background: #fff;
            opacity: 0.7;
        }
        .swiper-pagination-bullet-active {
            background: #6366f1;
            opacity: 1;
        }
        .swiper-button-next, .swiper-button-prev {
            color: #fff;
            text-shadow: 0 2px 8px #000;
        }
    </style>
    @endpush
</div>