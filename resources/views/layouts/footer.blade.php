<footer class="!bg-zinc-600 border-t text-white border-gray-200">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- About -->
            <div>
                <h3 class="text-sm font-semibold text-white tracking-wider uppercase">
                    About Us
                </h3>
                <p class="mt-4 text-base ">
                    {{ config('app.name') }} adalah toko parfum online terpercaya yang menyediakan berbagai macam parfum original dengan harga terbaik.
                </p>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-sm font-semibold tracking-wider uppercase">
                    Quick Links
                </h3>
                <ul role="list" class="mt-4 space-y-4">
                    <li>
                        <a href="{{ route('home') }}" class="text-base hover:text-indigo-900">
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('products.index') }}" class="text-base hover:text-indigo-900">
                            Products
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Customer Service -->
            <div>
                <h3 class="text-sm font-semibold text-white tracking-wider uppercase">
                    Customer Service
                </h3>
                <ul role="list" class="mt-4 space-y-4">
                    <li>
                        <a href="#" class="text-base text-white hover:text-indigo-600">
                            Contact Us
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-base text-white hover:text-indigo-600">
                            FAQ
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-base text-white hover:text-indigo-600">
                            Shipping Information
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 class="text-sm font-semibold text-white tracking-wider uppercase">
                    Contact Info
                </h3>
                <ul role="list" class="mt-4 space-y-4">
                    <li class="flex">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span class="ml-3 text-base text-white">
                            +62 123 4567 890
                        </span>
                    </li>
                    <li class="flex">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span class="ml-3 text-base text-white">
                            info@example.com
                        </span>
                    </li>
                    <li class="flex">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="ml-3 text-base text-white">
                            Jl. Example No. 123, Jakarta, Indonesia
                        </span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-12 border-t border-gray-200 pt-8">
            <p class="text-base text-white text-center">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </p>
        </div>
    </div>
</footer>