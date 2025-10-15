<div>
    <!-- Trigger Button (Optional) -->
    @if($showButton)
    <button 
        wire:click="open" 
        class="hover:cursor-pointer block bg-white/5 hover:bg-white/50 rounded-xl" 
        type="button">
        <svg class="w-8" viewBox="0 0 56 55" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
            <rect x="0.0234375" width="55" height="55" fill="url(#pattern0_1194_2969)" />
            <defs>
                <pattern id="pattern0_1194_2969" patternContentUnits="objectBoundingBox" width="1" height="1">
                    <use xlink:href="#image0_1194_2969" transform="scale(0.00390625)" />
                </pattern>
                <image id="image0_1194_2969" width="256" height="256" preserveAspectRatio="none" xlink:href="data:image/png;base64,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" />
            </defs>
        </svg>
    </button>
    @endif

    <!-- Modal -->
    @if($isOpen)
    <div 
        wire:click.self="close"
        class="fixed overflow-y-auto overflow-x-hidden top-0 right-0 left-0 z-50 flex justify-center items-center w-full md:inset-0 h-full max-h-full bg-gray-900/50">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600 border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                        {{ $isEditMode ? 'Edit Announcement' : 'New Announcement' }}
                    </h3>
                    <button 
                        wire:click="close" 
                        type="button" 
                        class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                
                <!-- Modal body -->
                <div class="p-4 md:p-5">
                    <form wire:submit.prevent="save" class="space-y-4">
                        <div>
                            <label for="title-{{ $modalId }}" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Headline</label>
                            <input 
                                wire:model="title" 
                                type="text" 
                                id="title-{{ $modalId }}" 
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" 
                                required />
                            @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        
                        <div>
                            <label for="details-{{ $modalId }}" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Details</label>
                            <textarea 
                                wire:model="details" 
                                rows="5" 
                                id="details-{{ $modalId }}" 
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white" 
                                required></textarea>
                            @error('details') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="flex w-full justify-end gap-2">
                            @if($isEditMode)
                            <button 
                                wire:click.prevent="delete" 
                                wire:confirm="Are you sure you want to delete this announcement?"
                                type="button" 
                                class="w-auto text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-red-500 dark:hover:bg-red-600 dark:focus:ring-red-800">
                                Delete
                            </button>
                            @endif
                            
                            <button 
                                type="submit" 
                                class="w-auto text-white bg-blue-950 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>