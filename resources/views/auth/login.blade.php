<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login – TrainCenter</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Sora', sans-serif; } </style>
</head>
<body class="h-full bg-slate-950 flex items-center justify-center p-4">

<div class="w-full max-w-md">
    <div class="text-center mb-8">
        <div class="w-14 h-14 rounded-2xl bg-blue-600 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-white">TrainCenter</h1>
        <p class="text-slate-500 text-sm mt-1">Sign in to your account</p>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8">
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            @if ($errors->any())
                <div class="bg-red-950 border border-red-800 text-red-400 text-sm px-4 py-3 rounded-xl">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label class="block text-slate-400 text-xs font-medium mb-1.5">Email address</label>
                <input name="email" type="email" value="{{ old('email') }}" required
                       class="w-full bg-slate-800 border border-slate-700 focus:border-blue-500 text-white text-sm px-4 py-3 rounded-xl outline-none transition-colors placeholder-slate-600"
                       placeholder="admin@example.com" />
            </div>

            <div>
                <label class="block text-slate-400 text-xs font-medium mb-1.5">Password</label>
                <input name="password" type="password" required
                       class="w-full bg-slate-800 border border-slate-700 focus:border-blue-500 text-white text-sm px-4 py-3 rounded-xl outline-none transition-colors placeholder-slate-600"
                       placeholder="••••••••" />
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 text-slate-400 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-700 bg-slate-800 text-blue-600">
                    Remember me
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-blue-400 hover:text-blue-300 text-xs">Forgot password?</a>
                @endif
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-500 text-white font-semibold text-sm py-3 rounded-xl transition-colors">
                Sign in
            </button>
        </form>
    </div>
</div>

</body>
</html>