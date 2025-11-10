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
                    {{ __('ui.messages.paste_csv_with_headers_or_lines') }}
                </div>
                <div class="text-xs text-gray-500 p-3 bg-gray-50 rounded border">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <strong class="text-gray-700">Dados pessoais:</strong><br>
                            <span class="text-gray-600">full_name, social_name, cpf, birth_date, rg_number, phone</span>
                        </div>
                        <div>
                            <strong class="text-gray-700">Endereço:</strong><br>
                            <span class="text-gray-600">cep, state, city, neighborhood, street, street_number, complement, identity_territory</span>
                        </div>
                        <div>
                            <strong class="text-gray-700">Universidade:</strong><br>
                            <span class="text-gray-600">university, course, university_function, education_level</span>
                        </div>
                        <div>
                            <strong class="text-gray-700">Socioeconômicos:</strong><br>
                            <span class="text-gray-600">gender, race_ethnicity, has_disability, disability_type, other_disability_type</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Settings Column -->
            <div class="space-y-4">
                <div>
                    <label for="bulk_role" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.default_role') }}</label>
                    <select 
                        wire:model="bulkDefaultRole" 
                        id="bulk_role" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                        :disabled="$isParsingBulk || $isCreatingBulk"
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
                        :disabled="$isParsingBulk || $isCreatingBulk"
                    >
                        <option value="">{{ __('admin.none') }}</option>
                        @foreach(\App\Models\Course::all() as $course)
                            <option value="{{ $course->id }}">{{ $course->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- CSV Input Section -->
        <div>
            <label for="bulk_input" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.csv') ?? 'CSV' }}</label>
            <textarea
                wire:model="bulkInput"
                id="bulk_input"
                rows="8"
                placeholder="name,email,role,password,full_name,social_name,cpf,birth_date,rg_number,phone,cep,state,city,neighborhood,street,street_number,complement,identity_territory,university,course,university_function,education_level,gender,race_ethnicity,has_disability,disability_type,other_disability_type&#10;Jane Doe,jane@example.com,student,secret123,Jane Doe,Jane,,12345678901,1990-01-01,123456789,11999999999,12345678,SP,São Paulo,Centro,Rua A,123,Apt 1,26,ufba,Engenharia,estudante,superior_completo,mulher_cisgenero,branca,false,,,,&#10;John Smith,john@example.com,professor,password123,John Smith,John,,98765432101,1985-05-15,987654321,11888888888,87654321,BA,Salvador,Barra,Rua B,456,,1,ufba,Medicina,professor,doutorado_completo,homem_cisgenero,pardo,true,visual,"
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150 font-mono text-sm"
                :disabled="$isParsingBulk || $isCreatingBulk"
            ></textarea>
            @if(!empty($bulkErrors))
                <ul class="mt-2 text-sm text-red-600 space-y-1">
                    @foreach($bulkErrors as $err)
                        <li>• {{ $err }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="flex justify-end">
            <x-loading-button 
                wire:click="parseBulk"
                :loading="$isParsingBulk"
                loading-text="{{ __('admin.parsing') }}"
                variant="secondary"
            >
                {{ __('admin.preview') }}
            </x-loading-button>
        </div>

        @if(!empty($bulkParsed))
            <!-- Preview Section -->
            <div class="border-t pt-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Preview ({{ count($bulkParsed) }} users)</h3>
                    <x-loading-button 
                        wire:click="createBulk"
                        :loading="$isCreatingBulk"
                        loading-text="{{ __('admin.creating') }}"
                        variant="primary"
                        :disabled="$this->bulkHasErrors"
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
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">CPF</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Univ.</th>
                                <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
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
                                    <td class="px-3 py-2 text-sm text-gray-500 font-mono">{{ $r['metadata']['cpf'] ?? '' }}</td>
                                    <td class="px-3 py-2 text-sm text-gray-500">{{ $r['metadata']['phone'] ?? '' }}</td>
                                    <td class="px-3 py-2 text-sm text-gray-500">{{ $r['metadata']['university'] ?? '' }}</td>
                                    <td class="px-3 py-2 text-sm">
                                        @if(!empty($r['errors']))
                                            <div class="max-w-xs">
                                                <div class="text-red-600 text-xs font-medium">Errors:</div>
                                                <ul class="text-red-600 text-xs space-y-1 mt-1">
                                                    @foreach(array_slice($r['errors'], 0, 3) as $e)
                                                        <li>• {{ Str::limit($e, 30) }}</li>
                                                    @endforeach
                                                    @if(count($r['errors']) > 3)
                                                        <li class="text-gray-500">+{{ count($r['errors']) - 3 }} more</li>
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

    <x-slot:footer>
        <div class="flex justify-end space-x-3">
            <button 
                wire:click="closeModal" 
                class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150 disabled:opacity-50"
                :disabled="$isParsingBulk || $isCreatingBulk"
            >
                {{ __('ui.common.close') }}
            </button>
        </div>
    </x-slot:footer>
</x-modal>
@endif
