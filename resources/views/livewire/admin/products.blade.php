<div>
<div class="px-0 md:px-0 py-6">
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Products</h1>
                <p class="text-sm text-gray-500">A list of all products in your store.</p>
            </div>
            <div>
                <button wire:click="create" type="button" class="inline-flex items-center px-4 py-2 bg-[#471eff] text-white rounded-md shadow hover:bg-indigo-700 transition">
                    <span class="material-icons mr-2">add</span> Add product
                </button>
            </div>
        </div>
        <div class="mt-8">
            @if($products->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($products as $product)
                        <tr>
                            <td class="py-4 px-4 whitespace-nowrap flex items-center">
                                @if($product->images)
                                    @php $images = is_array($product->images) ? $product->images : json_decode($product->images, true); @endphp
                                    <img src="{{ asset('storage/products/' . $images[0]) }}" alt="{{ $product->name }}" class="h-8 w-8 rounded-full mr-3">
                                @else
                                    <span class="material-icons text-2xl text-gray-300 mr-3">inventory_2</span>
                                @endif
                                <div>
                                    <div class="font-medium text-gray-900">{{ $product->name }}</div>
                                    <div class="text-gray-500 text-xs">{{ $product->gender }}</div>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-500">{{ $product->category->name }}</td>
                            <td class="px-4 py-4 text-sm text-gray-500">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="px-4 py-4 text-sm text-gray-500">{{ $product->stock }}</td>
                            <td class="px-4 py-4 text-sm text-gray-500">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                                </span>
                                @if($product->is_featured)
                                    <span class="ml-1 inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-yellow-100 text-yellow-800">
                                        Featured
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-right text-sm font-medium">
                                <button wire:click="edit({{ $product->id }})" class="text-[#471eff] hover:underline mr-4">Edit</button>
                                <button wire:click="delete({{ $product->id }})" wire:confirm="Are you sure you want to delete this product?" class="text-red-600 hover:underline">Delete</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $products->links() }}
                </div>
            </div>
            @else
            <div class="flex flex-col items-center justify-center h-60 text-gray-400">
                <span class="material-icons text-6xl mb-2">inventory_2</span>
                <div class="text-lg">Belum ada produk</div>
            </div>
            @endif
        </div>
    </div>
    <!-- Modal tetap seperti sebelumnya -->
    @if($showModal)
    <div class="custom-modal">
        <div class="modal-backdrop" wire:click="closeModal"></div>
        <div class="modal-dialog modal-dialog-lg">
            <div class="px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div>
                        <div class="mt-3 text-center sm:mt-5">
                            <h3 class="text-base font-semibold leading-6 text-gray-900" id="modal-title">
                                {{ $editMode ? 'Edit Product' : 'Add Product' }}
                            </h3>
                        </div>
                    </div>

                    <form wire:submit.prevent="save" class="mt-6 space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Name <span class="text-red-500">*</span></label>
                            <div class="mt-1">
                                <input type="text" wire:model.live="name" id="name" required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="category_id" class="block text-sm font-medium text-gray-700">Category <span class="text-red-500">*</span></label>
                            <div class="mt-1">
                                <select wire:model.live="category_id" id="category_id" required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="">Select a category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">Description <span class="text-red-500">*</span></label>
                            <div class="mt-1">
                                <textarea wire:model.live="description" id="description" rows="3" required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                                @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="price" class="block text-sm font-medium text-gray-700">Price <span class="text-red-500">*</span></label>
                                <div class="mt-1">
                                    <input type="number" wire:model.live="price" id="price" min="0" step="0.01" required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @error('price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div>
                                <label for="stock" class="block text-sm font-medium text-gray-700">Stock <span class="text-red-500">*</span></label>
                                <div class="mt-1">
                                    <input type="number" wire:model.live="stock" id="stock" min="0" required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @error('stock') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="gender" class="block text-sm font-medium text-gray-700">Gender <span class="text-red-500">*</span></label>
                            <div class="mt-1">
                                <select wire:model.live="gender" id="gender" required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="unisex">Unisex</option>
                                </select>
                                @error('gender') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="size" class="block text-sm font-medium text-gray-700">Size</label>
                            <div class="mt-1">
                                <input type="text" wire:model.live="size" id="size" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('size') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="ingredients" class="block text-sm font-medium text-gray-700">Ingredients</label>
                            <div class="mt-1">
                                <textarea wire:model.live="ingredients" id="ingredients" rows="3" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                                @error('ingredients') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="new_images" class="block text-sm font-medium text-gray-700">Images</label>
                            <div class="mt-1">
                                <input type="file" wire:model.live="new_images" id="new_images" multiple accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                @error('new_images.*') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        @if($images && count($images) > 0)
                            <div class="grid grid-cols-4 gap-4">
                                @foreach($images as $index => $image)
                                    <div class="relative">
                                        <img src="{{ Storage::url($image) }}" alt="Product image" class="h-20 w-20 object-cover rounded-lg">
                                        <button type="button" wire:click="removeImage({{ $index }})" class="absolute -top-2 -right-2 rounded-full bg-red-500 text-white p-1 hover:bg-red-600">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <div class="flex items-center space-x-4">
                            <label class="inline-flex items-center">
                                <input type="checkbox" wire:model.live="is_featured" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-600">Featured</span>
                            </label>

                            <label class="inline-flex items-center">
                                <input type="checkbox" wire:model.live="is_active" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-600">Active</span>
                            </label>
                        </div>

                        <div class="mt-5 sm:mt-6 sm:grid sm:grid-flow-row-dense sm:grid-cols-2 sm:gap-3">
                            <button type="submit" class="inline-flex w-full justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 sm:col-start-2">
                                {{ $editMode ? 'Update' : 'Create' }}
                            </button>
                            <button type="button" wire:click="closeModal" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:col-start-1 sm:mt-0">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</div>