<div class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-sm bg-white rounded-2xl shadow-xl ring-1 ring-slate-200 overflow-hidden">

        <div class="bg-gradient-to-br from-green-600 to-emerald-600 px-6 py-7 text-center">
            <div class="mx-auto h-12 w-12 rounded-2xl bg-white/15 flex items-center justify-center">
                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h1 class="mt-3 text-lg font-semibold text-white">You're signed in</h1>
            <p class="mt-1 text-sm text-emerald-100">Welcome, {{ $user->name }} 👋</p>
        </div>

        <div class="p-6 space-y-4">
            <dl class="divide-y divide-slate-100 text-sm">
                <div class="flex items-center justify-between py-2">
                    <dt class="text-slate-500">Name</dt>
                    <dd class="font-medium text-slate-900">{{ $user->name }}</dd>
                </div>
                <div class="flex items-center justify-between py-2">
                    <dt class="text-slate-500">Phone</dt>
                    <dd class="font-mono font-medium text-slate-900">{{ $user->phone_number }}</dd>
                </div>
                <div class="flex items-center justify-between py-2">
                    <dt class="text-slate-500">Verified</dt>
                    <dd>
                        <span class="inline-flex items-center gap-1 rounded-full bg-green-50 px-2 py-0.5 text-xs font-medium text-green-700 ring-1 ring-green-200">
                            ✓ {{ optional($user->phone_verified_at)->diffForHumans() ?? 'verified' }}
                        </span>
                    </dd>
                </div>
            </dl>

            <div class="rounded-lg bg-slate-50 ring-1 ring-slate-200 px-3 py-2">
                <p class="text-[11px] text-slate-400">PNV token (preview)</p>
                <p class="font-mono text-[11px] break-all text-slate-600">{{ \Illuminate\Support\Str::limit($user->pnv_token, 40) }}</p>
                <p class="mt-1 text-[11px] leading-snug text-slate-400">
                    In production, verify this token server-side with Firebase before trusting the number.
                </p>
            </div>

            <button wire:click="logout"
                class="w-full rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-200">
                Sign out
            </button>
        </div>
    </div>
</div>
