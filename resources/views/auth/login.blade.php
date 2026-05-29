<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — MediCare HMS</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.10.0/dist/full.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-base-200 min-h-screen flex items-center justify-center p-4">

<div class="w-full max-w-md">

    {{-- Logo --}}
    <div class="text-center mb-8">
        <div class="w-16 h-16 bg-primary rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
            <span class="text-white font-bold text-3xl">H</span>
        </div>
        <h1 class="text-2xl font-bold text-base-content">MediCare HMS</h1>
        <p class="text-base-content/50 text-sm mt-1">Hospital Management System</p>
    </div>

    {{-- Card --}}
    <div class="card bg-base-100 shadow-xl">
        <div class="card-body p-8">

            <h2 class="text-xl font-bold text-center mb-6">Sign In</h2>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="form-control mb-4">
                    <label class="label">
                        <span class="label-text font-medium">Email Address</span>
                    </label>
                    <input type="email"
                        name="email"
                        value="{{ old('email', 'admin@hospital.com') }}"
                        class="input input-bordered w-full @error('email') input-error @enderror"
                        placeholder="admin@hospital.com"
                        required autofocus>
                    @error('email')
                        <label class="label">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </label>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="form-control mb-4">
                    <label class="label">
                        <span class="label-text font-medium">Password</span>
                    </label>
                    <input type="password"
                        name="password"
                        class="input input-bordered w-full @error('password') input-error @enderror"
                        placeholder="••••••••"
                        required>
                    @error('password')
                        <label class="label">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </label>
                    @enderror
                </div>

                {{-- Remember --}}
                <div class="form-control mb-6">
                    <label class="label cursor-pointer justify-start gap-3">
                        <input type="checkbox" name="remember"
                            class="checkbox checkbox-primary checkbox-sm">
                        <span class="label-text">Remember me</span>
                    </label>
                </div>

                {{-- Button --}}
                <button type="submit" class="btn btn-primary w-full text-base">
                    Sign In
                </button>
            </form>

            {{-- Hint Box --}}
            <div class="mt-5 p-4 bg-base-200 rounded-xl">
                <p class="text-xs font-semibold text-base-content/50 uppercase tracking-wider mb-2">
                    Default Credentials
                </p>
                <div class="space-y-1.5">
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-base-content/50">Email</span>
                        <span class="font-mono bg-base-100 px-2 py-0.5 rounded text-primary">
                            admin@hospital.com
                        </span>
                    </div>
                    <div class="flex justify-between items-center text-xs">
                        <span class="text-base-content/50">Password</span>
                        <span class="font-mono bg-base-100 px-2 py-0.5 rounded text-primary">
                            password
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <p class="text-center text-xs text-base-content/30 mt-6">
        © {{ date('Y') }} MediCare HMS. All rights reserved.
    </p>
</div>

</body>
</html>
