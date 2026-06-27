<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Services\PnvTokenVerifier;
use App\Support\Pnv;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Manoar\FirebasePnv\Events\VerificationFailed;
use Manoar\FirebasePnv\Events\Verified;
use Manoar\FirebasePnv\Facades\FirebasePNV;
use Native\Mobile\Attributes\OnNative;

#[Layout('components.layouts.app')]
class Register extends Component
{
    #[Validate('required|string|min:2|max:60')]
    public string $name = '';

    /** Editable only in browser/simulation mode; on-device the number comes from the SIM. */
    public string $phone = '';

    public bool $simulate = false;

    public bool $verifying = false;

    public ?string $error = null;

    public function mount(): void
    {
        if (Auth::check()) {
            $this->redirectRoute('dashboard', navigate: true);

            return;
        }

        $this->simulate = Pnv::shouldSimulate();

        if ($this->simulate) {
            $this->phone = Pnv::demoNumber();
        }
    }

    /**
     * Step 1: collect the name, then verify the phone number.
     * On a real device this launches Firebase PNV (Credential Manager) and the
     * result returns asynchronously to onVerified()/onFailed(). In the browser we
     * simulate that callback so the whole flow is testable without a device.
     */
    public function register(): void
    {
        $this->validate();
        $this->error = null;
        $this->verifying = true;

        if ($this->simulate) {
            $phone = trim($this->phone);

            if (! preg_match('/^\+[1-9]\d{6,14}$/', $phone)) {
                $this->verifying = false;
                $this->addError('phone', 'Enter a valid E.164 number, e.g. +15555550100');

                return;
            }

            // Simulate the native "Verified" callback.
            $this->onVerified($phone, 'demo-simulated-token-'.Str::random(40));

            return;
        }

        FirebasePNV::verify()->id('register-'.$this->getId());
    }

    #[OnNative(Verified::class)]
    public function onVerified(string $phoneNumber, string $token, ?string $id = null): void
    {
        $check = app(PnvTokenVerifier::class)->verify($token, $phoneNumber);

        if (! $check['verified']) {
            $this->verifying = false;
            $this->error = 'Could not verify the phone number. Please try again.';

            return;
        }

        $phoneNumber = $check['phone_number'];

        if (User::where('phone_number', $phoneNumber)->exists()) {
            $this->verifying = false;
            $this->error = 'An account with this number already exists — please sign in instead.';

            return;
        }

        $user = User::create([
            'name' => $this->name,
            'phone_number' => $phoneNumber,
            'phone_verified_at' => now(),
            'pnv_token' => $token,
        ]);

        Auth::login($user, remember: true);
        session()->regenerate();

        $this->redirectRoute('dashboard', navigate: true);
    }

    #[OnNative(VerificationFailed::class)]
    public function onFailed(string $code, string $message, ?string $id = null): void
    {
        $this->verifying = false;
        $this->error = "Verification failed ({$code}): {$message}";
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}
