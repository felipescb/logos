<?php

namespace App\Livewire\Settings;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AvatarUpload extends Component
{
    use WithFileUploads;

    #[Rule('nullable|image|max:2048|dimensions:min_width=100,min_height=100')]
    public $avatar;

    public $isUploading = false;
    public $showRemoveConfirm = false;

    public function mount()
    {
        // Component is ready
    }

    /**
     * Upload and save the avatar
     */
    public function uploadAvatar()
    {
        $this->validate();

        if (!$this->avatar) {
            return;
        }

        $this->isUploading = true;

        try {
            $user = Auth::user();
            
            // Delete old avatar if exists
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Generate unique filename
            $filename = 'avatars/' . Str::uuid() . '.' . $this->avatar->getClientOriginalExtension();
            
            // Store the new avatar
            $path = $this->avatar->storeAs('', $filename, 'public');
            
            // Update user record
            $user->update(['avatar' => $path]);
            
            $this->dispatch('avatar-updated');
            $this->dispatch('profile-updated', name: $user->name);
            
            // Reset the form
            $this->reset('avatar');
            
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to upload avatar. Please try again.');
        } finally {
            $this->isUploading = false;
        }
    }

    /**
     * Remove the current avatar
     */
    public function removeAvatar()
    {
        $user = Auth::user();
        
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
            $user->update(['avatar' => null]);
            
            $this->dispatch('avatar-updated');
            $this->dispatch('profile-updated', name: $user->name);
        }
        
        $this->showRemoveConfirm = false;
    }

    /**
     * Cancel avatar removal
     */
    public function cancelRemove()
    {
        $this->showRemoveConfirm = false;
    }

    public function render()
    {
        return view('livewire.settings.avatar-upload');
    }
}
