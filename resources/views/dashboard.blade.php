<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookNest Dashboard</title>

    @vite('resources/css/app.css')
</head>

<body class="bg-stone-100">

    <nav class="bg-green-900 text-white p-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold">BookNest</h1>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button class="bg-white text-green-900 px-4 py-2 rounded">
                Logout
            </button>
        </form>
    </nav>

    <main class="p-6">
        <h2 class="text-2xl font-bold mb-2">
            {{ $role }} Dashboard
        </h2>

        <p>Welcome, {{ auth()->user()->name }}!</p>
    </main>

</body>
</html>