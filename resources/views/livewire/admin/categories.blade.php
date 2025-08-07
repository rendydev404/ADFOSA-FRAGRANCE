<div>
<div class="px-0 md:px-0 py-6">
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Categories</h1>
                <p class="text-sm text-gray-500">A list of all product categories.</p>
                    </div>
            <div>
                <button wire:click="create" type="button" class="inline-flex items-center px-4 py-2 bg-[#471eff] text-white rounded-md shadow hover:bg-indigo-700 transition">
                    <span class="material-icons mr-2">add</span> Add category
                        </button>
                    </div>
                </div>
        <div class="mt-8">
            @if($categories->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                            <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Products</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3"></th>
                                    </tr>
                                </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($categories as $category)
                                        <tr>
                            <td class="py-4 px-4 whitespace-nowrap flex items-center">
                                                    @if($category->image)
                                                        <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" class="h-8 w-8 rounded-full mr-3">
                                @else
                                    <span class="material-icons text-2xl text-gray-300 mr-3">category</span>
                                                    @endif
                                <div class="font-medium text-gray-900">{{ $category->name }}</div>
                                            </td>
                            <td class="px-4 py-4 text-sm text-gray-500">{{ Str::limit($category->description, 50) }}</td>
                            <td class="px-4 py-4 text-sm text-gray-500">{{ $category->products_count }}</td>
                            <td class="px-4 py-4 text-sm text-gray-500">
                                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                            <td class="px-4 py-4 text-right text-sm font-medium">
                                <button wire:click="edit({{ $category->id }})" class="text-[#471eff] hover:underline mr-4">Edit</button>
                                <button wire:click="delete({{ $category->id }})" wire:confirm="Are you sure you want to delete this category?" class="text-red-600 hover:underline">Delete</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="mt-4">
                                {{ $categories->links() }}
                            </div>
                        </div>
            @else
            <div class="flex flex-col items-center justify-center h-60 text-gray-400">
                <span class="material-icons text-6xl mb-2">category</span>
                <div class="text-lg">Belum ada kategori</div>
            </div>
            @endif
        </div>
    </div>
    <!-- Modal tetap seperti sebelumnya -->
    @if($showModal)
    <div class="custom-modal">
        <div class="modal-backdrop" wire:click="closeModal"></div>
        <div class="modal-dialog modal-dialog-lg">
            <!-- ...modal content... (tidak diubah) -->
            @php /* Modal content tetap, tidak perlu diubah di sini */ @endphp
        </div>
    </div>
    @endif
</div>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</div>