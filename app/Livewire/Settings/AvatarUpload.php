<?php

namespace App\Livewire\Settings;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\User; // Added this import for User model

class AvatarUpload extends Component
{
    use WithFileUploads;

    #[Rule('nullable|image|max:2048|dimensions:min_width=100,min_height=100')]
    public $avatar;

    public $isUploading = false;
    public $showRemoveConfirm = false;
    public $avatarUpdatedAt;
    public $currentUserAvatar;

    public function mount()
    {
        // Component is ready
        $this->avatarUpdatedAt = now()->timestamp;
        $this->currentUserAvatar = auth()->user()->avatar;
    }

    /**
     * Upload and save the avatar
     */
    public function uploadAvatar()
    {
        // Validate the file
        $this->validate([
            'avatar' => 'required|image|max:2048|dimensions:min_width=100,min_height=100'
        ]);

        if (!$this->avatar) {
            session()->flash('error', 'No file selected for upload.');
            return;
        }

        $this->isUploading = true;

        try {
            $user = Auth::user();
            
            // Debug: Log the current state
            \Log::info('Avatar upload started', [
                'user_id' => $user->id,
                'current_avatar' => $user->avatar,
                'new_file' => $this->avatar->getClientOriginalName()
            ]);
            
            // Delete old avatar if exists
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Generate unique filename
            $filename = 'avatars/' . Str::uuid() . '.' . $this->avatar->getClientOriginalExtension();
            
            // Store the new avatar
            $path = $this->avatar->storeAs('', $filename, 'public');
            
            \Log::info('New avatar stored', ['path' => $path]);
            
            // Update user record
            $user->update(['avatar' => $path]);
            
            // Refresh the user model to get updated data
            $user->refresh();
            
            // Refresh the authenticated user data
            Auth::setUser($user);
            
            \Log::info('User updated successfully', ['new_avatar' => $user->avatar]);
            
            $this->dispatch('avatar-updated');
            $this->dispatch('profile-updated', name: $user->name);
            
            // Reset the form
            $this->reset('avatar');
            
            // Update timestamp to force component refresh
            $this->avatarUpdatedAt = now()->timestamp;
            
            session()->flash('message', 'Avatar uploaded successfully!');
            
            // Force a page refresh to show the new avatar
            $this->dispatch('$refresh');
            
            // Update the current user avatar property
            $this->currentUserAvatar = $user->avatar;
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Avatar validation failed', ['errors' => $e->errors()]);
            session()->flash('error', 'Please select a valid image file (PNG, JPG, GIF) under 2MB with minimum dimensions of 100x100 pixels.');
        } catch (\Exception $e) {
            \Log::error('Avatar upload failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            session()->flash('error', 'Failed to upload avatar: ' . $e->getMessage());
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

    /**
     * Refresh user data
     */
    public function refreshUserData()
    {
        $user = User::find(Auth::id());
        $user->refresh();
        $this->currentUserAvatar = $user->avatar;
        $this->avatarUpdatedAt = now()->timestamp;
    }

    public function render()
    {
        // Get a fresh user instance to ensure all properties and methods are available
        $user = User::find(Auth::id());
        return view('livewire.settings.avatar-upload', [
            'currentUser' => $user
        ]);
    }
}
