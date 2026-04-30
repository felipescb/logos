@if($showBulkCreateModal)
<x-modal :title="__('admin.bulk_create')" close="closeModal" :max-width="'max-w-[80vw]'">
    <div class="space-y-6">
        <!-- Flash Messages within Modal -->
        @if(session()->has('error'))
            <flux:callout variant="danger" icon="x-circle">
                <flux:callout.heading>{{ __('admin.error') ?? __('ui.error') ?? 'Error' }}</flux:callout.heading>
                <flux:callout.text>{{ session('error') }}</flux:callout.text>
            </flux:callout>
        @endif
        
        <!-- Instructions and Settings Row -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Instructions Column -->
            <div class="lg:col-span-2">
                <div class="text-sm text-gray-600 mb-3">
                    {{ __('admin.bulk_csv_help') }}
                </div>
                <div class="text-xs text-gray-500 p-3 bg-gray-50 rounded border">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <strong class="text-gray-700">{{ __('admin.bulk_csv_personal_data') }}:</strong><br>
                            <span class="text-gray-600">{{ __('admin.bulk_csv_personal_data_fields') }}</span>
                        </div>
                        <div>
                            <strong class="text-gray-700">{{ __('admin.bulk_csv_academic_data') }}:</strong><br>
                            <span class="text-gray-600">{{ __('admin.bulk_csv_academic_data_fields') }}</span>
                        </div>
                        <div class="lg:col-span-2">
                            <strong class="text-gray-700">{{ __('admin.bulk_csv_unused_data') }}:</strong><br>
                            <span class="text-gray-600">{{ __('admin.bulk_csv_unused_data_fields') }}</span>
                        </div>
                    </div>
                </div>
                <flux:callout class="mt-3" variant="info" icon="information-circle">
                    <flux:callout.text>{{ __('admin.bulk_csv_password_notice') }}</flux:callout.text>
                </flux:callout>
            </div>

            <!-- Settings Column -->
            <div class="space-y-4">
                <div>
                    <label for="bulk_role" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.default_role') }}</label>
                    <select 
                        wire:model="bulkDefaultRole" 
                        id="bulk_role" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                        @disabled($isParsingBulk || $isCreatingBulk)
                    >
                        <option value="student">{{ __('admin.roles.student') }}</option>
                        <option value="professor">{{ __('admin.roles.professor') }}</option>
                        <option value="admin">{{ __('admin.roles.admin') }}</option>
                    </select>
                </div>

                <div>
                    <label for="bulk_course" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.default_course') }}</label>
                    <select 
                        wire:model="bulkCourseId" 
                        id="bulk_course" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                        @disabled($isParsingBulk || $isCreatingBulk)
                    >
                        <option value="">{{ __('admin.none') }}</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>

                <label class="flex items-start gap-3 rounded-lg border border-gray-200 bg-gray-50 p-3 text-sm text-gray-700">
                    <input
                        type="checkbox"
                        wire:model="bulkSkipCredentialEmails"
                        class="mt-1 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                        wire:loading.attr="disabled"
                        wire:target="parseBulk,createBulk"
                        @disabled($isParsingBulk || $isCreatingBulk)
                    />
                    <span>
                        <span class="block font-medium text-gray-900">{{ __('admin.bulk_skip_credential_emails') }}</span>
                        <span class="block text-xs text-gray-500">{{ __('admin.bulk_skip_credential_emails_help') }}</span>
                    </span>
                </label>
            </div>
        </div>

        <!-- CSV Input Section -->
        <div>
            <label for="bulk_input" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.csv') ?? 'CSV' }}</label>
            <textarea
                wire:model="bulkInput"
                id="bulk_input"
                rows="8"
                placeholder="Submission ID,Respondent ID,Submitted at,Nome,Telefone,E-mail,Em qual cidade reside atualmente?,Universidade,Curso de graduação,Semestre,Comprovante de matrícula,Qual sua ideia de projeto de economia criativa?,Por que você quer ser aluno(a) do curso?,utm_source,utm_medium&#10;5XXDpzo,81PYlDO,2026-04-05 19:14:20,Jamile Portugal,5571991892742,jamile@example.com,Salvador,UFBA (Salvador),Administração,6º semestre,..."
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 font-mono text-sm"
                wire:loading.attr="disabled"
                wire:target="parseBulk"
                @disabled($isParsingBulk || $isCreatingBulk)
            ></textarea>
            <div wire:loading.flex wire:target="parseBulk" class="mt-3 items-center gap-2 rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-sm font-medium text-blue-700">
                <x-loading-spinner size="sm" color="blue" inline="true" />
                <span>{{ __('admin.bulk_processing_csv') }}</span>
            </div>
            @if(!empty($bulkErrors))
                <ul class="mt-2 text-sm text-red-600 space-y-1">
                    @foreach($bulkErrors as $err)
                        <li>• {{ $err }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        @if(!empty($bulkHeaders))
            <div class="border rounded-lg p-4 bg-white">
                <div class="mb-4">
                    <h3 class="text-lg font-medium text-gray-900">{{ __('admin.bulk_mapping_title') }}</h3>
                    <p class="text-sm text-gray-600">{{ __('admin.bulk_mapping_help') }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach([
                        'name' => __('admin.name') . ' *',
                        'email' => __('admin.email') . ' *',
                        'phone' => __('admin.phone'),
                        'city' => __('admin.city'),
                        'university' => __('admin.university'),
                    ] as $field => $label)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" for="bulk_map_{{ $field }}">{{ $label }}</label>
                            <select
                                wire:model="bulkColumnMap.{{ $field }}"
                                id="bulk_map_{{ $field }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                                wire:loading.attr="disabled"
                                wire:target="parseBulk"
                                @disabled($isParsingBulk || $isCreatingBulk)
                            >
                                <option value="">{{ __('admin.bulk_do_not_import') }}</option>
                                @foreach($bulkHeaders as $index => $header)
                                    <option value="{{ $index }}">{{ $header }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="flex justify-end">
            <x-loading-button 
                wire:click="parseBulk"
                wire:loading.attr="disabled"
                wire:target="parseBulk"
                :loading="$isParsingBulk"
                loading-text="{{ __('admin.parsing') }}"
                variant="secondary"
            >
                <span wire:loading.remove wire:target="parseBulk">{{ __('admin.preview') }}</span>
                <span wire:loading.inline-flex wire:target="parseBulk" class="items-center gap-2">
                    <x-loading-spinner size="sm" color="white" inline="true" />
                    {{ __('admin.parsing') }}
                </span>
            </x-loading-button>
        </div>

        <div wire:loading.flex wire:target="parseBulk" class="items-center justify-center rounded-lg border border-dashed border-gray-300 bg-gray-50 px-4 py-8 text-gray-600">
            <div class="flex flex-col items-center gap-3 text-center">
                <x-loading-spinner size="lg" color="blue" />
                <div>
                    <p class="font-semibold text-gray-800">{{ __('admin.bulk_processing_csv') }}</p>
                    <p class="text-sm text-gray-500">{{ __('admin.bulk_processing_csv_help') }}</p>
                </div>
            </div>
        </div>

        <div wire:loading.remove wire:target="parseBulk">
        @if(!empty($bulkParsed))
            <!-- Preview Section -->
            <div class="border-t pt-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">{{ __('admin.bulk_preview_title', ['count' => count($bulkParsed)]) }}</h3>
                    <x-loading-button 
                        wire:click="createBulk"
                        :loading="$isCreatingBulk"
                        loading-text="{{ __('admin.creating') }}"
                        variant="primary"
                        :disabled="$this->bulkHasErrors || $isParsingBulk"
                    >
                        {{ __('admin.create_users') }}
                    </x-loading-button>
                </div>
                
                <div class="overflow-x-auto border rounded-lg max-h-96">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 sticky top-0">
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.name') }}</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.email') }}</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.role') }}</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.phone') }}</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.city') }}</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.university') }}</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.bulk_status') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($bulkParsed as $r)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-2 text-sm text-gray-500">{{ $r['row'] }}</td>
                                    <td class="px-3 py-2 text-sm text-gray-900 font-medium">{{ $r['name'] }}</td>
                                    <td class="px-3 py-2 text-sm text-gray-900">{{ $r['email'] }}</td>
                                    <td class="px-3 py-2 text-sm">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                            @if($r['role'] === 'admin') bg-red-100 text-red-800
                                            @elseif($r['role'] === 'professor') bg-blue-100 text-blue-800
                                            @else bg-green-100 text-green-800 @endif">
                                            {{ $r['role'] }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 text-sm text-gray-500">{{ $r['metadata']['phone'] ?? '' }}</td>
                                    <td class="px-3 py-2 text-sm text-gray-500">{{ $r['metadata']['city'] ?? '' }}</td>
                                    <td class="px-3 py-2 text-sm text-gray-500">{{ $r['metadata']['university'] ?? '' }}</td>
                                    <td class="px-3 py-2 text-sm">
                                        @if(!empty($r['errors']))
                                            <div class="max-w-xs">
                                                <div class="text-red-600 text-xs font-medium">{{ __('admin.bulk_errors') }}</div>
                                                <ul class="text-red-600 text-xs space-y-1 mt-1">
                                                    @foreach(array_slice($r['errors'], 0, 3) as $e)
                                                        <li>• {{ Str::limit($e, 30) }}</li>
                                                    @endforeach
                                                    @if(count($r['errors']) > 3)
                                                        <li class="text-gray-500">{{ __('admin.bulk_more_errors', ['count' => count($r['errors']) - 3]) }}</li>
                                                    @endif
                                                </ul>
                                            </div>
                                        @else
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                ✓ {{ __('admin.valid') }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
        </div>
    </div>

    <x-slot:footer>
        <div class="flex justify-end space-x-3">
            <button 
                wire:click="closeModal" 
                class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150 disabled:opacity-50"
                @disabled($isParsingBulk || $isCreatingBulk)
            >
                {{ __('ui.common.close') }}
            </button>
        </div>
    </x-slot:footer>
</x-modal>
@endif
