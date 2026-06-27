<div class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-sm bg-white rounded-2xl shadow-xl ring-1 ring-slate-200 overflow-hidden">

        <div class="bg-gradient-to-br from-indigo-600 to-violet-600 px-6 py-7 text-center">
            <div class="mx-auto h-12 w-12 rounded-2xl bg-white/15 flex items-center justify-center">
                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V7a4.5 4.5 0 10-9 0v3.5M6 10.5h12v9H6z" />
                </svg>
            </div>
            <h1 class="mt-3 text-lg font-semibold text-white">Welcome back</h1>
            <p class="mt-1 text-sm text-indigo-100">Sign in with your phone — one tap, no password.</p>
        </div>

        <form wire:submit="login" class="p-6 space-y-4">

            @if ($simulate)
                <div class="rounded-lg bg-amber-50 ring-1 ring-amber-200 px-3 py-2 text-[12px] leading-snug text-amber-700">
                    <strong>Demo mode (browser).</strong> Verification is simulated. Use a number you registered
                    with to sign in.
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Phone number (E.164)</label>
                    <input type="text" wire:model="phone" placeholder="+15555550100" autofocus
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none" />
                    @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            @endif

            @if ($error)
                <div class="rounded-lg bg-red-50 ring-1 ring-red-200 px-3 py-2 text-sm text-red-700">{{ $error }}</div>
            @endif

            <button type="submit" wire:loading.attr="disabled" @disabled($verifying)
                class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow hover:bg-indigo-700 disabled:opacity-60 disabled:cursor-not-allowed">
                <svg wire:loading class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
                </svg>
                <span wire:loading.remove>Verify phone &amp; sign in</span>
                <span wire:loading>{{ $simulate ? 'Verifying…' : 'Waiting for consent…' }}</span>
            </button>

            <p class="text-center text-sm text-slate-500">
                New here?
                <a href="{{ route('register') }}" wire:navigate class="font-medium text-indigo-600 hover:underline">Create an account</a>
            </p>
        </form>
    </div>
</div>
