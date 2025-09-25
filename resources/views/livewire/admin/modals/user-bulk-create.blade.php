@if($showBulkCreateModal)
<x-modal :title="__('admin.bulk_create')" close="closeModal">
    <div class="space-y-4">
        <!-- Flash Messages within Modal -->
        @if(session()->has('error'))
            <x-flash-message type="error">
                {{ session('error') }}
            </x-flash-message>
        @endif
        
        <div class="text-sm text-gray-600">
            {{ __('ui.messages.paste_csv_with_headers_or_lines') }}
        </div>

        <div>
            <label for="bulk_role" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.default_role') }}</label>
            <select 
                wire:model="bulkDefaultRole" 
                id="bulk_role" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                :disabled="$wire.isParsingBulk || $wire.isCreatingBulk"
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
                :disabled="$wire.isParsingBulk || $wire.isCreatingBulk"
            >
                <option value="">{{ __('admin.none') }}</option>
                @foreach(($courses ?? []) as $course)
                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="bulk_input" class="block text-sm font-medium text-gray-700 mb-2">{{ __('admin.csv') ?? 'CSV' }}</label>
            <textarea
                wire:model="bulkInput"
                id="bulk_input"
                rows="8"
                placeholder="name,email,role,password&#10;Jane Doe,jane@example.com,student,secret123&#10;John Smith,john@example.com,professor,"
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-150"
                :disabled="$wire.isParsingBulk || $wire.isCreatingBulk"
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
            <div class="overflow-x-auto border rounded">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.name') }}</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.email') }}</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.role') }}</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('auth.password') }}</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($bulkParsed as $r)
                            <tr>
                                <td class="px-4 py-2 text-sm text-gray-500">{{ $r['row'] }}</td>
                                <td class="px-4 py-2 text-sm text-gray-900">{{ $r['name'] }}</td>
                                <td class="px-4 py-2 text-sm text-gray-900">{{ $r['email'] }}</td>
                                <td class="px-4 py-2 text-sm text-gray-900">{{ $r['role'] }}</td>
                                <td class="px-4 py-2 text-sm text-gray-500">••••••••</td>
                                <td class="px-4 py-2 text-sm">
                                    @if(!empty($r['errors']))
                                        <ul class="text-red-600 space-y-1">
                                            @foreach($r['errors'] as $e)
                                                <li>• {{ $e }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">{{ __('admin.valid') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end">
                <x-loading-button 
                    wire:click="createBulk"
                    :loading="$wire.isCreatingBulk"
                    loading-text="{{ __('admin.creating') }}"
                    variant="primary"
                    :disabled="$wire.bulkHasErrors"
                >
                    {{ __('admin.create_users') }}
                </x-loading-button>
            </div>
        @endif
    </div>

    <x-slot:footer>
        <div class="flex justify-end space-x-3">
            <button 
                wire:click="closeModal" 
                class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-150 disabled:opacity-50"
                :disabled="$wire.isParsingBulk || $wire.isCreatingBulk"
            >
                {{ __('ui.common.close') }}
            </button>
        </div>
    </x-slot:footer>
</x-modal>
@endif
