<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Firebase PNV — Registration Demo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full bg-gradient-to-b from-slate-100 to-slate-200 text-slate-900 antialiased">
    <div class="min-h-screen flex items-center justify-center p-6">
        <div class="w-full max-w-md">
            <div class="text-center">
                <div class="mx-auto h-16 w-16 rounded-3xl bg-gradient-to-br from-indigo-600 to-violet-600 flex items-center justify-center shadow-lg">
                    <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <rect x="7" y="2.5" width="10" height="19" rx="2.5" /><path stroke-linecap="round" d="M11 18.5h2" />
                    </svg>
                </div>
                <h1 class="mt-5 text-2xl font-bold tracking-tight">Phone-first registration</h1>
                <p class="mt-2 text-slate-600">
                    A real-world demo: register and sign in using <strong>Firebase Phone Number
                    Verification</strong> — one tap, verified by the carrier, no SMS code or password.
                </p>
            </div>

            <div class="mt-8 space-y-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="block w-full rounded-xl bg-indigo-600 px-4 py-3 text-center text-sm font-semibold text-white shadow hover:bg-indigo-700">
                        Go to your dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}"
                        class="block w-full rounded-xl bg-indigo-600 px-4 py-3 text-center text-sm font-semibold text-white shadow hover:bg-indigo-700">
                        Create an account
                    </a>
                    <a href="{{ route('login') }}"
                        class="block w-full rounded-xl bg-white px-4 py-3 text-center text-sm font-semibold text-slate-700 shadow ring-1 ring-slate-200 hover:bg-slate-50">
                        I already have an account
                    </a>
                @endauth
            </div>

            <div class="mt-8 rounded-xl bg-white/70 ring-1 ring-slate-200 p-4 text-sm text-slate-600">
                <p class="font-medium text-slate-800">How it works</p>
                <ol class="mt-2 list-decimal space-y-1 pl-5">
                    <li>You enter your name and tap <em>Verify phone</em>.</li>
                    <li>On Android, <code class="text-indigo-600">FirebasePNV::verify()</code> opens the Credential
                        Manager to confirm your SIM number with the carrier.</li>
                    <li>The app receives a <code class="text-indigo-600">Verified</code> event with the number + a
                        signed token, creates your account, and signs you in.</li>
                </ol>
                <p class="mt-3 text-[12px] text-amber-700">
                    In a browser, step 2 is <strong>simulated</strong> so you can try the flow without a device.
                    Run it on Android with <code>php artisan native:run</code> for real verification.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
