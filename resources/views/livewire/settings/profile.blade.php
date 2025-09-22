<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;

new class extends Component {
    use WithFileUploads;

    public string $name = '';
    public string $username = '';
    public string $email = '';
    public ?string $phone = null;
    public ?string $address = null;
    public ?string $gender = null;
    public ?string $date_of_birth = null;
    public $avatar = null;

    public function mount(): void
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->username = $user->username;
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->address = $user->address;
        $this->gender = $user->gender;
        $this->date_of_birth = optional($user->date_of_birth)->format('Y-m-d');
        $this->avatar = $user->avatar;
    }

    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'in:male,female,other'],
            'date_of_birth' => ['nullable', 'date'],
            'avatar' => ['nullable', 'image', 'max:5024'], // max 2MB
        ]);

        if ($this->avatar) {
            $validated['avatar'] = $this->avatar->store('avatars', 'public');
        }

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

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
};
?>

<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout :heading="__('Profile')" :subheading="__('Update your personal information')">
        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            <flux:input wire:model="name" :label="__('Name')" type="text" required autofocus />
            <flux:input wire:model="username" :label="__('Username')" type="text" required />
            <flux:input wire:model="email" :label="__('Email')" type="email" required />

            {{-- Phone --}}
            <flux:input wire:model="phone" :label="__('Phone')" type="text" />

            {{-- Address --}}
            <flux:input wire:model="address" :label="__('Address')" type="text" />

            {{-- Gender --}}
            <flux:select wire:model="gender" :label="__('Gender')">
                <option value="">Select gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
            </flux:select>

            {{-- Date of Birth --}}
            <flux:input wire:model="date_of_birth" :label="__('Date of Birth')" type="date" />

            {{-- Avatar --}}
            <flux:input wire:model="avatar" :label="__('Avatar')" type="file" accept="image/*" />

            @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !auth()->user()->hasVerifiedEmail())
                <div class="mt-2 text-sm text-red-500">
                    {{ __('Your email address is unverified.') }}
                    <flux:link wire:click.prevent="resendVerificationNotification">
                        {{ __('Click to resend verification email.') }}</flux:link>
                </div>
            @endif

            <div class="flex items-center gap-4">
                <flux:button variant="primary" type="submit">{{ __('Save') }}</flux:button>
                <x-action-message on="profile-updated">{{ __('Saved.') }}</x-action-message>
            </div>
        </form>

        <livewire:settings.delete-user-form />
    </x-settings.layout>

</section>
