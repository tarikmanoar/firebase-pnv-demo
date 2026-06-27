<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Services\PnvTokenVerifier;
use App\Support\Pnv;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Manoar\FirebasePnv\Events\VerificationFailed;
use Manoar\FirebasePnv\Events\Verified;
use Manoar\FirebasePnv\Facades\FirebasePNV;
use Native\Mobile\Attributes\OnNative;

#[Layout('components.layouts.app')]
class Login extends Component
{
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
     * Sign in by verifying the device's phone number. No password — the verified
     * number IS the credential.
     */
    public function login(): void
    {
        $this->error = null;
        $this->verifying = true;

        if ($this->simulate) {
            $phone = trim($this->phone);

            if (! preg_match('/^\+[1-9]\d{6,14}$/', $phone)) {
                $this->verifying = false;
                $this->addError('phone', 'Enter a valid E.164 number, e.g. +15555550100');

                return;
            }

            $this->onVerified($phone, 'demo-simulated-token-'.Str::random(40));

            return;
        }

        FirebasePNV::verify()->id('login-'.$this->getId());
    }

    #[OnNative(Verified::class)]
    public function onVerified(string $phoneNumber, string $token, ?string $id = null): void
    {
        $check = app(PnvTokenVerifier::class)->verify($token, $phoneNumber);
        $phoneNumber = $check['phone_number'];

        $user = User::where('phone_number', $phoneNumber)->first();

        if (! $user || ! $check['verified']) {
            $this->verifying = false;
            $this->error = "No account found for {$phoneNumber}. Please register first.";

            return;
        }

        $user->update([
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
        return view('livewire.auth.login');
    }
}
