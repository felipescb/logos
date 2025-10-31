<?php

use App\Constants\UserMetadata;
use App\Models\User;
use App\Rules\CepValidation;
use App\Rules\CpfValidation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;

new class extends Component {
    use WithFileUploads;

    // Basic Information
    public string $name = '';
    
    // Personal Information
    public $full_name;
    public $social_name;
    public $cpf;
    public $birth_date;
    public $rg_number;
    public $phone;

    // Address Information
    public $cep;
    public $state;
    public $city;
    public $neighborhood;
    public $street;
    public $street_number;
    public $complement;
    public $identity_territory;

    // University Information
    public $university;
    public $course;
    public $university_function;
    public $education_level;

    // Socioeconomic Information
    public $gender;
    public $race_ethnicity;
    public $has_disability;
    public $disability_type;
    public $other_disability_type;

    // Avatar
    public $avatar;

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $user = Auth::user();
        
        // Basic Information
        $this->name = $user->name;
        
        // Personal Information
        $this->full_name = $user->full_name;
        $this->social_name = $user->social_name;
        $this->cpf = $user->cpf;
        $this->birth_date = $user->birth_date ? $user->birth_date->format('Y-m-d') : null;
        $this->rg_number = $user->rg_number;
        $this->phone = $user->phone;

        // Address Information
        $this->cep = $user->cep;
        $this->state = $user->state;
        $this->city = $user->city;
        $this->neighborhood = $user->neighborhood;
        $this->street = $user->street;
        $this->street_number = $user->street_number;
        $this->complement = $user->complement;
        $this->identity_territory = $user->identity_territory;

        // University Information
        $this->university = $user->university;
        $this->course = $user->course;
        $this->university_function = $user->university_function;
        $this->education_level = $user->education_level;

        // Socioeconomic Information
        $this->gender = $user->gender;
        $this->race_ethnicity = $user->race_ethnicity;
        $this->has_disability = $user->has_disability;
        $this->disability_type = $user->disability_type;
        $this->other_disability_type = $user->other_disability_type;
    }

    protected function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'full_name' => 'nullable|string|max:255',
            'social_name' => 'nullable|string|max:255',
            'cpf' => ['nullable', new CpfValidation()],
            'birth_date' => 'nullable|date|before:today',
            'rg_number' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:20',
            'cep' => ['nullable', new CepValidation()],
            'state' => 'nullable|string|max:2',
            'city' => 'nullable|string|max:255',
            'neighborhood' => 'nullable|string|max:255',
            'street' => 'nullable|string|max:255',
            'street_number' => 'nullable|string|max:20',
            'complement' => 'nullable|string|max:255',
            'identity_territory' => 'nullable|string|max:255',
            'university' => 'nullable|string|max:255',
            'course' => 'nullable|string|max:255',
            'university_function' => 'nullable|in:servidor,estudante,professor,sociedade',
            'education_level' => 'nullable|string',
            'gender' => 'nullable|string',
            'race_ethnicity' => 'nullable|string',
            'has_disability' => 'nullable|boolean',
            'disability_type' => 'nullable|string',
            'other_disability_type' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|max:2048',
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $this->validate();

        $user = Auth::user();

        // Handle avatar upload
        if ($this->avatar) {
            $avatarPath = $this->avatar->store('avatars', 'public');
            $user->avatar = $avatarPath;
        }

        // Update user data
        $user->update([
            'name' => $this->name,
            'full_name' => $this->full_name,
            'social_name' => $this->social_name,
            'cpf' => $this->cpf,
            'birth_date' => $this->birth_date,
            'rg_number' => $this->rg_number,
            'phone' => $this->phone,
            'cep' => $this->cep,
            'state' => $this->state,
            'city' => $this->city,
            'neighborhood' => $this->neighborhood,
            'street' => $this->street,
            'street_number' => $this->street_number,
            'complement' => $this->complement,
            'identity_territory' => $this->identity_territory,
            'university' => $this->university,
            'course' => $this->course,
            'university_function' => $this->university_function,
            'education_level' => $this->education_level,
            'gender' => $this->gender,
            'race_ethnicity' => $this->race_ethnicity,
            'has_disability' => $this->has_disability,
            'disability_type' => $this->disability_type,
            'other_disability_type' => $this->other_disability_type,
        ]);

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section class="w-full px-3 py-6">
    {{-- @include('partials.settings-heading') --}}

    <x-settings.layout :heading="__('settings.profile_information')" :subheading="__('settings.profile_information_description')" maxWidth="max-w-7xl">
        <div class="space-y-4">
            <!-- Avatar Section -->
            <div class="bg-white shadow-sm border border-gray-200 rounded-lg">
                <div class="px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Foto de Perfil</h2>
                    <div class="flex items-center space-x-6">
                        <div class="flex-shrink-0">
                            @if(auth()->user()->hasAvatar())
                                <img class="h-20 w-20 rounded-full object-cover" src="{{ auth()->user()->avatar_url }}" alt="Avatar">
                            @else
                                <div class="h-20 w-20 rounded-full {{ auth()->user()->getAvatarBackgroundColor() }} flex items-center justify-center text-white text-xl font-bold">
                                    {{ auth()->user()->initials() }}
                                </div>
                            @endif
                        </div>
                        <div>
                            <input type="file" wire:model="avatar" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            @error('avatar') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Information Section -->
            <div class="bg-white shadow-sm border border-gray-200 rounded-lg">
                <div class="px-6 py-4">
                    <form wire:submit="updateProfileInformation" class="space-y-4">
                        <!-- Basic Information -->
                        <div class="border-b border-gray-200 pb-4">
                            <h2 class="text-lg font-semibold text-gray-900 mb-3">Informações Básicas</h2>
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <div class="space-y-2">
                                    <label for="name" class="block text-sm font-semibold text-gray-900">{{ __('settings.name') }}</label>
                                    <input 
                                        wire:model="name"
                                        id="name"
                                        type="text" 
                                        required 
                                        autofocus 
                                        autocomplete="name"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    />
                                    @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-900">{{ __('settings.email') }}</label>
                                    <input 
                                        type="email" 
                                        disabled
                                        value="{{ auth()->user()->email }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 bg-gray-50 cursor-not-allowed focus:outline-none"
                                    />
                                    <p class="text-sm text-gray-600 mt-1">{{ __('settings.email_change_disabled') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Personal Information -->
                        <div class="border-b border-gray-200 pb-4">
                            <h2 class="text-lg font-semibold text-gray-900 mb-3">Informações Pessoais</h2>
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-900">Nome Completo</label>
                                    <input type="text" wire:model="full_name" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('full_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-900">Nome Social (se houver)</label>
                                    <input type="text" wire:model="social_name" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('social_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-900">CPF</label>
                                    <input type="text" wire:model="cpf" placeholder="000.000.000-00" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('cpf') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-900">Data de Nascimento</label>
                                    <input type="date" wire:model="birth_date" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('birth_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-900">RG (Número)</label>
                                    <input type="text" wire:model="rg_number" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('rg_number') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-900">Telefone</label>
                                    <input type="text" wire:model="phone" placeholder="(00) 00000-0000" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Address Information -->
                        <div class="border-b border-gray-200 pb-4">
                            <h2 class="text-lg font-semibold text-gray-900 mb-3">Endereço</h2>
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-900">CEP</label>
                                    <input type="text" wire:model="cep" placeholder="00000-000" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('cep') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-900">Estado</label>
                                    <select wire:model="state" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="">Selecione o estado</option>
                                        @foreach(UserMetadata::STATES as $key => $value)
                                            <option value="{{ $key }}">{{ $value }}</option>
                                        @endforeach
                                    </select>
                                    @error('state') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-900">Cidade</label>
                                    <input type="text" wire:model="city" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('city') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-900">Bairro/Comunidade</label>
                                    <input type="text" wire:model="neighborhood" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('neighborhood') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-900">Logradouro (rua, avenida, estrada, ...)</label>
                                    <input type="text" wire:model="street" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('street') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-900">Número</label>
                                    <input type="text" wire:model="street_number" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('street_number') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-900">Complemento</label>
                                    <input type="text" wire:model="complement" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('complement') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-900">Territórios de Identidade</label>
                                    <select wire:model="identity_territory" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="">Selecione o território</option>
                                        @foreach(UserMetadata::IDENTITY_TERRITORIES as $key => $value)
                                            <option value="{{ $key }}">{{ $key }} - {{ $value }}</option>
                                        @endforeach
                                    </select>
                                    @error('identity_territory') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- University Information -->
                        <div class="border-b border-gray-200 pb-4">
                            <h2 class="text-lg font-semibold text-gray-900 mb-3">Informações Universitárias</h2>
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-900">Universidade de Origem</label>
                                    <select wire:model="university" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="">Selecione a universidade</option>
                                        @foreach(UserMetadata::UNIVERSITIES as $key => $value)
                                            <option value="{{ $key }}">{{ $value }}</option>
                                        @endforeach
                                    </select>
                                    @error('university') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-900">Curso</label>
                                    <input type="text" wire:model="course" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('course') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-900">Função na Universidade</label>
                                    <select wire:model="university_function" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="">Selecione a função</option>
                                        @foreach(UserMetadata::UNIVERSITY_FUNCTIONS as $key => $value)
                                            <option value="{{ $key }}">{{ $value }}</option>
                                        @endforeach
                                    </select>
                                    @error('university_function') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-900">Grau de Escolaridade</label>
                                    <select wire:model="education_level" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="">Selecione o grau</option>
                                        @foreach(UserMetadata::EDUCATION_LEVELS as $key => $value)
                                            <option value="{{ $key }}">{{ $value }}</option>
                                        @endforeach
                                    </select>
                                    @error('education_level') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Socioeconomic Information -->
                        <div class="border-b border-gray-200 pb-4">
                            <h2 class="text-lg font-semibold text-gray-900 mb-3">Identificação Socioeconômica</h2>
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-900">Gênero</label>
                                    <select wire:model="gender" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="">Selecione o gênero</option>
                                        @foreach(UserMetadata::GENDERS as $key => $value)
                                            <option value="{{ $key }}">{{ $value }}</option>
                                        @endforeach
                                    </select>
                                    @error('gender') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-900">Raça/Cor/Etnia</label>
                                    <select wire:model="race_ethnicity" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="">Selecione a raça/cor/etnia</option>
                                        @foreach(UserMetadata::RACE_ETHNICITIES as $key => $value)
                                            <option value="{{ $key }}">{{ $value }}</option>
                                        @endforeach
                                    </select>
                                    @error('race_ethnicity') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Disability Information -->
                        <div class="pb-4">
                            <h2 class="text-lg font-semibold text-gray-900 mb-3">Informações sobre Deficiência</h2>
                            <div class="space-y-6">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-900 mb-2">Você é uma Pessoa com Deficiência - PCD?</label>
                                    <div class="flex space-x-4">
                                        <label class="flex items-center">
                                            <input type="radio" wire:model="has_disability" value="1" class="mr-2">
                                            <span class="text-gray-900">Sim</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="radio" wire:model="has_disability" value="0" class="mr-2">
                                            <span class="text-gray-900">Não</span>
                                        </label>
                                    </div>
                                    @error('has_disability') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                @if($has_disability)
                                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                        <div class="space-y-2">
                                            <label class="block text-sm font-semibold text-gray-900">Tipo de Deficiência</label>
                                            <select wire:model="disability_type" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                                <option value="">Selecione o tipo</option>
                                                @foreach(UserMetadata::DISABILITY_TYPES as $key => $value)
                                                    <option value="{{ $key }}">{{ $value }}</option>
                                                @endforeach
                                            </select>
                                            @error('disability_type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                        </div>
                                        @if($disability_type === 'outro')
                                            <div class="space-y-2">
                                                <label class="block text-sm font-semibold text-gray-900">Especifique o tipo</label>
                                                <input type="text" wire:model="other_disability_type" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                                @error('other_disability_type') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>

                        @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail &&! auth()->user()->hasVerifiedEmail())
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-5">
                                <div class="flex">
                                    <svg class="w-6 h-6 text-yellow-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                    </svg>
                                    <div class="text-yellow-800">
                                        <p class="text-base font-medium mb-2">{{ __('settings.email_address_unverified') }}</p>
                                        <flux:link class="text-base cursor-pointer font-semibold underline hover:no-underline text-yellow-700 hover:text-yellow-800" wire:click.prevent="resendVerificationNotification">
                                            {{ __('settings.click_here_resend_verification') }}
                                        </flux:link>
                                    </div>
                                </div>

                                @if (session('status') === 'verification-link-sent')
                                    <div class="mt-3 p-3 bg-green-50 border border-green-200 rounded-md">
                                        <flux:text class="text-base font-semibold text-green-700">
                                            {{ __('settings.new_verification_link_sent') }}
                                        </flux:text>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div class="flex items-center justify-center pt-6 border-t border-gray-200">
                            <flux:button variant="primary" type="submit" class="px-10 py-3 text-base font-semibold bg-blue-600 hover:bg-blue-700 focus:ring-blue-500 text-white">
                                {{ __('settings.save') }}
                            </flux:button>
                        </div>

                        <div class="text-center">
                            <x-action-message class="text-green-700 font-semibold text-base" on="profile-updated">
                                {{ __('settings.saved') }}
                            </x-action-message>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Danger Zone Section -->
            <div class="bg-white shadow-sm border border-red-200 rounded-lg">
                <div class="px-6 py-4">
                    <div class="mb-4">
                        <h3 class="text-lg font-bold leading-7 text-red-900 mb-2 tracking-tight">{{ __('settings.danger_zone') }}</h3>
                        <p class="text-sm text-red-700 leading-relaxed font-medium">{{ __('settings.danger_zone_description') }}</p>
                    </div>

                    <div class="bg-red-100 border border-red-300 rounded-lg p-4">
                        <livewire:settings.delete-user-form />
                    </div>
                </div>
            </div>
        </div>
    </x-settings.layout>
</section>
