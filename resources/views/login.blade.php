<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>

<div class="min-h-screen flex items-center justify-center bg-black/50">
    <div class="bg-white w-[400px] p-9 rounded-2xl text-center shadow-xl">

        <h2 class="text-3xl font-bold mb-4">Masuk</h2>

        @if(session('error'))
            <p class="text-red-500 mb-4">{{ session('error') }}</p>
        @endif

        <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-4">
            @csrf
            <input type="email" name="email" placeholder="Email"
                   class="px-4 py-3 rounded-lg bg-gray-200">

            <input type="password" name="password" placeholder="Password"
                   class="px-4 py-3 rounded-lg bg-gray-200">

            <button class="bg-black text-white py-3 rounded-full">
                Login
            </button>
        </form>

    </div>
</div>

</body>
</html>