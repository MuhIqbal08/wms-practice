<x-layouts.guest title="Sign In">
    <form action="{{ route('login.attempt') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <h2 class="text-base font-extrabold text-brand-navy">Sign in to your account</h2>
            <p class="text-xs text-slate-600 mt-1">Enter your employee credentials to access the warehouse console.</p>
        </div>

        @if (session('error'))
            <x-alert type="error" :message="session('error')" />
        @endif

        <x-form-input
            name="email"
            type="email"
            label="Email Address"
            placeholder="name@company.com"
            required
            autocomplete="email"
        />

        <x-form-input
            name="password"
            type="password"
            label="Password"
            placeholder="Enter your password"
            required
            autocomplete="current-password"
        />

        <div class="flex items-center justify-between text-xs">
            <label class="inline-flex items-center gap-2 text-slate-700 font-medium cursor-pointer">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    class="w-4 h-4 rounded border-slate-300 text-brand-navy focus:ring-brand-navy"
                >
                <span>Remember this device</span>
            </label>
        </div>

        <x-button type="submit" class="w-full">
            Sign In to Dashboard
        </x-button>
    </form>
</x-layouts.guest>
