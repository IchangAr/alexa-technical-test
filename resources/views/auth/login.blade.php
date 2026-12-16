<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Alexa Medika</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <x-card>
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-bold text-slate-800">Alexa Medika</h1>
                <p class="text-sm text-slate-500 mt-1">Silakan masuk menggunakan akun Anda</p>
            </div>

            @if ($errors->any())
                <x-alert type="error" class="mb-4">
                    {{ $errors->first() }}
                </x-alert>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf
                <x-input
                    label="Email"
                    type="email"
                    name="email"
                    placeholder="nama@alexamedika.com"
                    :required="true"
                    autofocus
                />

                <x-input
                    label="Password"
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    :required="true"
                />

                <x-button type="submit" variant="primary" class="w-full">
                    Masuk
                </x-button>
            </form>
        </x-card>
    </div>
</body>
</html>