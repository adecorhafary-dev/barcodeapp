<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — Kedai Siiteng</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-cream-100 px-4">
    <div class="w-full max-w-md rounded-[2rem] bg-cream-50 p-8 shadow-soft">
        <div class="text-center">
            <div class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-coffee-500 font-serif text-2xl text-white">K</div>
            <h1 class="mt-5 font-serif text-3xl font-semibold text-coffee-700">Kedai Siiteng</h1>
            <p class="mt-2 text-sm text-muted">Masuk ke dashboard admin atau kasir</p>
        </div>
        <form action="{{ route('login.store') }}" method="POST" class="mt-8">
            @csrf
            <label class="block text-sm font-semibold text-coffee-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="input-field mt-2">
            <label class="mt-5 block text-sm font-semibold text-coffee-700">Password</label>
            <input type="password" name="password" required class="input-field mt-2">
            <label class="mt-5 flex items-center gap-2 text-sm text-muted"><input type="checkbox" name="remember" value="1" class="rounded text-coffee-500"> Ingat saya</label>
            @if ($errors->any())<p class="mt-4 rounded-xl bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</p>@endif
            <button class="btn-primary mt-6 w-full">Masuk Dashboard</button>
        </form>
    </div>
</body>
</html>
