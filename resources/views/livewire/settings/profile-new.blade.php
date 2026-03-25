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

<div class="mx-auto max-w-7xl py-8 px-4 md:px-8">
        <form wire:submit="updateProfileInformation" class="space-y-8">
            {{-- Foto de Perfil --}}
            <div>
                <h2 class="text-xl font-bold text-white mb-4">Foto de Perfil</h2>
                <div class="rounded-xl border border-white/15 bg-white/5 p-5">
                    <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                        <div class="flex items-center gap-4">
                            <x-avatar :user="auth()->user()" size="3xl" class="ring-2 ring-[#FFAF35]/60" />

                            <div class="text-sm text-white/85">
                                <p class="font-semibold">Imagem atual</p>
                                <p class="text-white/65">PNG, JPG ou WEBP at&eacute; 2MB.</p>
                            </div>
                        </div>

                        <div class="w-full md:max-w-md space-y-2">
                            <label for="avatar" class="block text-sm font-semibold text-white">Alterar foto</label>
                            <input
                                id="avatar"
                                type="file"
                                wire:model="avatar"
                                accept="image/*"
                                class="block w-full text-sm text-white/80 file:mr-4 file:cursor-pointer file:rounded-md file:border-0 file:bg-[#FFAF35] file:px-4 file:py-2 file:font-semibold file:text-[#2A2320] hover:file:bg-[#ffbf5f]"
                            />
                            <div wire:loading wire:target="avatar" class="text-xs text-[#FFAF35]">Carregando imagem...</div>
                            @error('avatar') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    @if($avatar && method_exists($avatar, 'temporaryUrl'))
                        <div class="mt-4 rounded-lg border border-white/15 bg-black/15 p-4">
                            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-white/70">Pr&eacute;-visualiza&ccedil;&atilde;o</p>
                            <img src="{{ $avatar->temporaryUrl() }}" alt="Pr&eacute;-visualiza&ccedil;&atilde;o da nova foto de perfil" class="h-24 w-24 rounded-full object-cover ring-2 ring-[#FFAF35]/70">
                        </div>
                    @endif
                </div>
            </div>

            {{-- Informações Básicas --}}
            <div>
                <h2 class="text-xl font-bold text-white mb-4">Informações Básicas</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-semibold text-white">Nome</label>
                        <input 
                            wire:model="name"
                            id="name"
                            type="text" 
                            required 
                            autofocus 
                            autocomplete="name"
                            class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]"
                        />
                        @error('name') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-white">E-mail</label>
                        <input 
                            type="email" 
                            disabled
                            value="{{ auth()->user()->email }}"
                            class="w-full px-3 py-2 bg-white/50 border-2 border-[#FFAF35] rounded-md text-gray-900 cursor-not-allowed focus:outline-none"
                        />
                        <p class="text-xs text-white/70 mt-1">O endereço de e-mail não pode ser alterado por motivos de segurança.</p>
                    </div>
                </div>
            </div>

            {{-- Informações Pessoais --}}
            <div>
                <h2 class="text-xl font-bold text-white mb-4">Informações Pessoais</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-white">Nome Completo</label>
                        <input type="text" wire:model="full_name" class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]">
                        @error('full_name') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-white">Nome Social (Se houver)</label>
                        <input type="text" wire:model="social_name" class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]">
                        @error('social_name') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-white">CPF</label>
                        <input type="text" wire:model="cpf" placeholder="000.000.000-00" class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]">
                        @error('cpf') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-white">Data de Nascimento</label>
                        <input type="date" wire:model="birth_date" class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]">
                        @error('birth_date') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-white">RG (Número)</label>
                        <input type="text" wire:model="rg_number" class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]">
                        @error('rg_number') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-white">Telefone</label>
                        <input type="text" wire:model="phone" placeholder="(00) 00000-0000" class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]">
                        @error('phone') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- Endereço --}}
            <div>
                <h2 class="text-xl font-bold text-white mb-4">Endereço</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-white">CEP</label>
                        <input type="text" wire:model="cep" placeholder="00000-000" class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]">
                        @error('cep') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-white">Estado</label>
                        <select wire:model="state" class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]">
                            <option value="">Selecione o estado</option>
                            @foreach(UserMetadata::STATES as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </select>
                        @error('state') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-white">Cidade</label>
                        <input type="text" wire:model="city" class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]">
                        @error('city') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-white">Bairro/Comunidade</label>
                        <input type="text" wire:model="neighborhood" class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]">
                        @error('neighborhood') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-white">Logradouro (rua, avenida, estrada, ...)</label>
                        <input type="text" wire:model="street" class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]">
                        @error('street') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-white">Número</label>
                        <input type="text" wire:model="street_number" class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]">
                        @error('street_number') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-white">Complemento</label>
                        <input type="text" wire:model="complement" class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]">
                        @error('complement') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- Informações Universitárias --}}
            <div>
                <h2 class="text-xl font-bold text-white mb-4">Informações Universitárias</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-white">Universidade de Origem</label>
                        <select wire:model="university" class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]">
                            <option value="">Selecione a universidade</option>
                            @foreach(UserMetadata::UNIVERSITIES as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </select>
                        @error('university') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-white">Curso</label>
                        <input type="text" wire:model="course" class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]">
                        @error('course') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-white">Função na Universidade</label>
                        <select wire:model="university_function" class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]">
                            <option value="">Selecione a função</option>
                            @foreach(UserMetadata::UNIVERSITY_FUNCTIONS as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </select>
                        @error('university_function') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-white">Grau de Escolaridade</label>
                        <select wire:model="education_level" class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]">
                            <option value="">Selecione o grau</option>
                            @foreach(UserMetadata::EDUCATION_LEVELS as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </select>
                        @error('education_level') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- Identificação Socioeconômica --}}
            <div>
                <h2 class="text-xl font-bold text-white mb-4">Identificação Socioeconômica</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-white">Gênero</label>
                        <select wire:model="gender" class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]">
                            <option value="">Selecione o gênero</option>
                            @foreach(UserMetadata::GENDERS as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </select>
                        @error('gender') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-white">Raça/Cor/Etnia</label>
                        <select wire:model="race_ethnicity" class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]">
                            <option value="">Selecione a raça/cor/etnia</option>
                            @foreach(UserMetadata::RACE_ETHNICITIES as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </select>
                        @error('race_ethnicity') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            {{-- Informações sobre Deficiência --}}
            <div>
                <h2 class="text-xl font-bold text-white mb-4">Informações sobre Deficiência</h2>
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-white mb-3">Você é uma Pessoa com Deficiência - PCD?</label>
                        <div class="flex space-x-6">
                            <label class="flex items-center">
                                <input type="radio" wire:model="has_disability" value="1" class="mr-2 w-4 h-4 text-[#FFAF35] border-gray-300 focus:ring-[#FFAF35]">
                                <span class="text-white font-semibold">SIM</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" wire:model="has_disability" value="0" class="mr-2 w-4 h-4 text-[#FFAF35] border-gray-300 focus:ring-[#FFAF35]">
                                <span class="text-white font-semibold">NÃO</span>
                            </label>
                        </div>
                        @error('has_disability') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    @if($has_disability == 1 || $has_disability === true)
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-white">Se sim, qual?</label>
                            <select wire:model="disability_type" class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]">
                                <option value="">Selecione o tipo</option>
                                @foreach(UserMetadata::DISABILITY_TYPES as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                            @error('disability_type') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                            
                            @if($disability_type === 'outro')
                                <div class="mt-4 space-y-2">
                                    <label class="block text-sm font-semibold text-white">Especifique o tipo</label>
                                    <input type="text" wire:model="other_disability_type" class="w-full px-3 py-2 bg-white/90 border-2 border-[#FFAF35] rounded-md text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-[#FFAF35] focus:border-[#FFAF35]">
                                    @error('other_disability_type') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            {{-- Save Button --}}
            <div class="flex justify-center pt-6">
                <button type="submit" class="px-12 py-4 bg-[#FD4047] hover:bg-[#FD4047]/90 text-white font-bold uppercase tracking-wide rounded-lg transition-colors duration-200 shadow-lg">
                    Salvar
                </button>
            </div>

            <div class="text-center">
                <x-action-message class="text-green-400 font-semibold text-base" on="profile-updated">
                    {{ __('settings.saved') }}
                </x-action-message>
            </div>
        </form>

        {{-- Account Deletion Section --}}
        <div class="mt-12 pt-8 border-t border-white/10">
            <div class="bg-[#3a3330] border border-white/10 rounded-lg p-6">
                <h3 class="text-xl font-bold text-white mb-2">ATENÇÃO!</h3>
                <p class="text-white mb-6">EXCLUA SUA CONTA E TODOS OS SEUS RECURSOS</p>
                <livewire:settings.delete-user-form-new />
            </div>
        </div>
    </div>
</div>
