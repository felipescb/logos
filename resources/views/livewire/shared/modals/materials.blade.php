@if($showMaterialsModal && $materialTargetType && $materialTargetId)
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto h-full w-full z-[2147483647]" style="background-color: rgba(0, 0, 0, 0.5); z-index: 2147483647 !important;" id="materialsModal" wire:ignore>
        <div class="min-h-full w-full flex items-start justify-center px-3 pt-24 pb-6 sm:px-4 sm:pt-40">
        <div class="relative p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white" style="z-index: 2147483647 !important;">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">
                            {{ __('admin.manage_materials') ?? 'Gerenciar Materiais' }}
                        </h3>
                        <p class="text-sm text-gray-600 mt-1">{{ $materialTargetTitle }}</p>
                    </div>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 mb-4">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-sm text-amber-700">
                            {{ __('admin.materials_info') ?? 'Estes ficheiros ficarão disponíveis para os alunos na área do curso/módulo.' }}
                        </p>
                    </div>
                </div>

                <livewire:components.file-upload
                    :attachable-type="$materialTargetType"
                    :attachable-id="$materialTargetId"
                    :uploaded-by="auth()->id()" />
            </div>
        </div>
        </div>
    </div>
@endif
