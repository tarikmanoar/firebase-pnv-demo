# Firebase PNV — Phone-First Registration Demo

A complete **Laravel 13** application showing a real-world use case for the
[`tarikmanoar/firebase-pnv`](https://github.com/tarikmanoar/firebase-pnv) plugin:
**user registration and login using Firebase Phone Number Verification (PNV)** —
one tap, verified by the carrier, no SMS code and no password.

It's built as a [NativePHP Mobile](https://nativephp.com/docs/mobile) app so the
real native flow runs on Android, **and** it runs in a plain browser with the
verification step **simulated**, so anyone can try the flow without a device or
Firebase project.

```
Enter name ─► tap "Verify phone" ─► Firebase PNV (Credential Manager)
            ─► Verified event (number + signed token) ─► account created ─► signed in
```

## Two ways to run it

| Mode | Phone verification | Needs |
|---|---|---|
| **Browser (demo)** | **Simulated** in PHP | just PHP + `php artisan serve` |
| **Android device** | **Real** Firebase PNV SDK | NativePHP + Firebase setup |

The app auto-detects which mode it's in via `config('nativephp-internal.running')`
(see [`app/Support/Pnv.php`](app/Support/Pnv.php)). Override with `PNV_DEMO_SIMULATE`.

## Quick start (browser)

```bash
composer install
cp .env.example .env          # (already present after create-project)
php artisan key:generate
php artisan migrate
php artisan serve
```

Open <http://127.0.0.1:8000>:

1. **Create an account** — enter a name; a demo phone (`+15555550100`) is
   pre-filled and editable. Tap **Verify phone & create account**.
2. You're verified, the account is created, and you land on the **dashboard**.
3. **Sign out**, then **Sign in** with the same number to see returning-user login.
4. Try registering the same number twice, or signing in with an unknown number,
   to see the guard rails.

> In browser mode an amber **“Demo mode”** banner appears and the phone field is
> editable. On a real device the number is read from the SIM and can't be typed.

## How it works

| Concern | Where |
|---|---|
| Phone-first `users` schema (`phone_number`, `phone_verified_at`, `pnv_token`) | [`database/migrations/0001_01_01_000000_create_users_table.php`](database/migrations/0001_01_01_000000_create_users_table.php) |
| Trigger verification + handle the result | [`app/Livewire/Auth/Register.php`](app/Livewire/Auth/Register.php), [`Login.php`](app/Livewire/Auth/Login.php) |
| Real vs simulated detection | [`app/Support/Pnv.php`](app/Support/Pnv.php) |
| Server-side token verification (stub + production notes) | [`app/Services/PnvTokenVerifier.php`](app/Services/PnvTokenVerifier.php) |
| Dashboard / session auth | [`app/Livewire/Dashboard.php`](app/Livewire/Dashboard.php) |

The Livewire components call **`FirebasePNV::verify()`** and react to the plugin's
Laravel events with NativePHP's `#[OnNative(...)]` attribute:

```php
FirebasePNV::verify()->id('register-'.$this->getId());

#[OnNative(Verified::class)]
public function onVerified(string $phoneNumber, string $token, ?string $id = null): void
{
    // verify $token server-side, then create the user + sign in
}

#[OnNative(VerificationFailed::class)]
public function onFailed(string $code, string $message, ?string $id = null): void { /* ... */ }
```

In browser mode, `register()`/`login()` call `onVerified()` directly with a
simulated number + token, so the exact same handler runs in both modes.

## Running on a real Android device

```bash
# 0. Generate the native workspace (the /nativephp dir is gitignored — it's
#    regenerated here, not committed).
php artisan native:install --force

# 1. Firebase: add your Android app, drop google-services.json into the
#    generated Android project, and apply the google-services Gradle plugin
#    (see the plugin README "Android setup").
# 2. (optional) SIM-less testing on an emulator:
echo 'FIREBASE_PNV_TEST_TOKEN="your-console-test-token"' >> .env

# 3. Build & run on the device/emulator:
php artisan native:run
```

On-device, `FirebasePNV::verify()` opens the Android Credential Manager, confirms
the SIM number with the carrier, and returns a signed token — no simulation.

## Security note

The dashboard shows a token preview for learning purposes. In production, **send
the signed `pnv_token` to your backend and verify it with Firebase before trusting
the number** — see [`PnvTokenVerifier`](app/Services/PnvTokenVerifier.php). The raw
phone number is display-only; the token is the proof.

## Tests

```bash
php artisan test
```

Covers the full simulated flow: registration, duplicate-number block, login,
unknown-number error, page rendering, and auth protection
([`tests/Feature/PhoneAuthTest.php`](tests/Feature/PhoneAuthTest.php),
[`PagesTest.php`](tests/Feature/PagesTest.php)).

## Stack

Laravel 13 · Livewire 4 · `nativephp/mobile` 3.3 · `tarikmanoar/firebase-pnv` ^1.0.3 ·
SQLite · Tailwind (CDN, build-free for the demo).
