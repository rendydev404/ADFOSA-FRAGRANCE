<div>
<div class="px-0 md:px-0 py-6">
    <div class="bg-white shadow rounded-lg p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Banners</h1>
                <p class="text-sm text-gray-500">A list of all banners in your store.</p>
            </div>
            <div>
                <button wire:click="create" type="button" class="inline-flex items-center px-4 py-2 bg-[#471eff] text-white rounded-md shadow hover:bg-indigo-700 transition">
                    <span class="material-icons mr-2">add</span> Add banner
                </button>
            </div>
        </div>
        <div class="mt-8">
            @if($banners->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Banner</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Position</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Period</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($banners as $banner)
                        <tr>
                            <td class="py-4 px-4 whitespace-nowrap flex items-center">
                                <img src="{{ Storage::url(Str::startsWith($banner->image, 'banners/') ? $banner->image : 'banners/' . $banner->image) }}" alt="{{ $banner->title }}" class="h-12 w-20 object-cover rounded mr-3">
                                <div>
                                    <div class="font-medium text-gray-900">{{ $banner->title }}</div>
                                    <div class="text-gray-500 text-xs">{{ Str::limit($banner->description, 50) }}</div>
                                    @if($banner->url)
                                        <div class="text-xs text-indigo-600">
                                            <a href="{{ $banner->url }}" target="_blank">{{ Str::limit($banner->url, 30) }}</a>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-500">{{ $banner->position }}</td>
                            <td class="px-4 py-4 text-sm text-gray-500">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $banner->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $banner->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-500">
                                @if($banner->start_date || $banner->end_date)
                                    <div>
                                        @if($banner->start_date)
                                            <div>From: {{ $banner->start_date->format('d M Y') }}</div>
                                        @endif
                                        @if($banner->end_date)
                                            <div>To: {{ $banner->end_date->format('d M Y') }}</div>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-gray-400">No period set</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-right text-sm font-medium">
                                <button wire:click="edit({{ $banner->id }})" class="text-[#471eff] hover:underline mr-4">Edit</button>
                                <button @click="$dispatch('confirm-delete', {id: {{ $banner->id }} })" class="text-red-600 hover:underline">Delete</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $banners->links() }}
                </div>
            </div>
            @else
            <div class="flex flex-col items-center justify-center h-60 text-gray-400">
                <span class="material-icons text-6xl mb-2">image</span>
                <div class="text-lg">Belum ada banner</div>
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
                                {{ $editMode ? 'Edit Banner' : 'Add Banner' }}
                            </h3>
                        </div>
                    </div>

                    <form wire:submit.prevent="save" class="mt-6 space-y-6">
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700">Title <span class="text-red-500">*</span></label>
                            <div class="mt-1">
                                <input type="text" wire:model.live="title" id="title" required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <div class="mt-1">
                                <textarea wire:model.live="description" id="description" rows="3" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                                @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="url" class="block text-sm font-medium text-gray-700">URL</label>
                            <div class="mt-1">
                                <input type="text" wire:model.live="url" id="url" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('url') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="position" class="block text-sm font-medium text-gray-700">Position <span class="text-xs text-gray-400">(Semakin kecil, semakin di depan di slider)</span></label>
                            <div class="mt-1">
                                <input type="number" wire:model.live="position" id="position" min="0" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                @error('position') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="image" class="block text-sm font-medium text-gray-700">Image <span class="text-red-500">*</span></label>
                            <div class="mt-1">
                                <input type="file" wire:model.live="image" id="image" accept="image/*" required class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                @error('image') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date</label>
                                <div class="mt-1">
                                    <input type="date" wire:model.live="start_date" id="start_date" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @error('start_date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div>
                                <label for="end_date" class="block text-sm font-medium text-gray-700">End Date</label>
                                <div class="mt-1">
                                    <input type="date" wire:model.live="end_date" id="end_date" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    @error('end_date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="inline-flex items-center">
                                <input type="checkbox" wire:model.live="is_active" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-600">Active</span>
                            </label>
                            @error('is_active') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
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
<!-- Custom confirm modal -->
<div x-data="{ showConfirm: false, deleteId: null }" @confirm-delete.window="showConfirm = true; deleteId = $event.detail.id">
    <template x-if="showConfirm">
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
            <div class="bg-white rounded-lg shadow-lg p-8 max-w-sm w-full text-center">
                <h2 class="text-xl font-bold mb-4 text-gray-800">Konfirmasi Hapus</h2>
                <p class="mb-6 text-gray-600">Apakah Anda yakin ingin menghapus banner ini?</p>
                <div class="flex gap-4 justify-center">
                    <button @click="showConfirm = false" class="px-4 py-2 rounded bg-gray-200 text-gray-700 hover:bg-gray-300">Batal</button>
                    <button @click="$wire.delete(deleteId); showConfirm = false" class="px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700">Hapus</button>
                </div>
            </div>
        </div>
    </template>
</div>
</div>