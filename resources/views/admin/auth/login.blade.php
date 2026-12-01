<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign in | Admin</title>
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    @vite(['resources/css/admin.css'])
</head>
<body>
    <main class="mx-auto flex min-h-screen max-w-sm flex-col justify-center p-4">
        <div class="card">
            <h1 class="text-xl font-bold">{{ site('brand_name') }}</h1>
            <p class="mb-4 text-slate-600">Sign in to the admin</p>

            @if (session('status'))
                <p class="mb-3 rounded-md bg-green-50 p-3 text-green-900" role="status">{{ session('status') }}</p>
            @endif
            @if (session('error'))
                <p class="mb-3 rounded-md bg-red-50 p-3 text-red-900" role="alert">{{ session('error') }}</p>
            @endif

            <form method="post" action="{{ route('admin.login.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="label" for="email">Email</label>
                    <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus
                           @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email')<p id="email-error" class="mt-1 text-sm text-danger" role="alert">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="password">Password</label>
                    <input class="input" id="password" type="password" name="password" autocomplete="current-password" required>
                </div>
                <label class="flex items-center gap-2"><input type="checkbox" name="remember" value="1" class="size-4"> Keep me signed in</label>
                <button class="btn btn-primary w-full" type="submit">Sign in</button>
            </form>
        </div>
    </main>
</body>
</html>
