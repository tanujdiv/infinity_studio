<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Infinity Studios Lush</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#080808] text-neutral-200 min-h-screen flex items-center justify-center p-6">
    <div class="max-w-lg w-full bg-[#161616] border border-[#D4A359]/40 rounded-2xl p-8 text-center space-y-5">
        <h1 class="text-2xl font-bold text-white">Welcome, {{ auth()->user()->name }}</h1>
        <p class="text-sm text-neutral-400">Admin authentication is active. Full dashboard with graphs will be added in
            Step 5.</p>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit"
                class="px-6 py-2.5 rounded-full bg-[#D4A359] text-black font-semibold text-xs uppercase tracking-wider">
                Logout
            </button>
        </form>
    </div>
</body>

</html>