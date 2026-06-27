<div class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-sm bg-white rounded-2xl shadow-xl ring-1 ring-slate-200 overflow-hidden">

        <div class="bg-gradient-to-br from-indigo-600 to-violet-600 px-6 py-7 text-center">
            <div class="mx-auto h-12 w-12 rounded-2xl bg-white/15 flex items-center justify-center">
                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <rect x="7" y="2.5" width="10" height="19" rx="2.5" /><path stroke-linecap="round" d="M11 18.5h2" />
                </svg>
            </div>
            <h1 class="mt-3 text-lg font-semibold text-white">Create your account</h1>
            <p class="mt-1 text-sm text-indigo-100">Sign up with your phone — verified in one tap, no SMS.</p>
        </div>

        <form wire:submit="register" class="p-6 space-y-4">

            @if ($simulate)
                <div class="rounded-lg bg-amber-50 ring-1 ring-amber-200 px-3 py-2 text-[12px] leading-snug text-amber-700">
                    <strong>Demo mode (browser).</strong> Phone verification is simulated. On a real Android
                    device this calls the Firebase PNV SDK and reads the SIM number automatically.
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-slate-700">Your name</label>
                <input type="text" wire:model="name" autofocus autocomplete="name"
                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none" />
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            @if ($simulate)
                <div>
                    <label class="block text-sm font-medium text-slate-700">Phone number (E.164)</label>
                    <input type="text" wire:model="phone" placeholder="+15555550100"
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none" />
                    <p class="mt-1 text-[11px] text-slate-400">On-device this comes from the SIM. Edit it here to test different numbers.</p>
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
                <span wire:loading.remove>Verify phone &amp; create account</span>
                <span wire:loading>{{ $simulate ? 'Verifying…' : 'Waiting for consent…' }}</span>
            </button>

            <p class="text-center text-sm text-slate-500">
                Already have an account?
                <a href="{{ route('login') }}" wire:navigate class="font-medium text-indigo-600 hover:underline">Sign in</a>
            </p>
        </form>
    </div>
</div>
