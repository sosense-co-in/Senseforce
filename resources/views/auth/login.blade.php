<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SeseForce</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-r from-blue-900 via-green-900 to-blue-900 min-h-screen flex items-center justify-center text-white">

    <div class="w-full max-w-md bg-gray-800 rounded-2xl shadow-xl p-8">
        <div class="text-center mb-6">
            <h2 class="text-3xl font-bold text-green-400">SenseFox</h2>
            <p class="text-sm text-gray-300 mt-1">Login to continue</p>
        </div>

        @if (session('error'))
            <div class="bg-red-500 text-white text-sm px-4 py-2 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-gray-200">Email Address</label>
                <input type="email" name="email" id="email" required
                       class="mt-1 w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-200">Password</label>
                <input type="password" name="password" id="password" required
                       class="mt-1 w-full px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center text-gray-300">
                    <input type="checkbox" name="remember" class="mr-2 bg-gray-700 border border-gray-600 rounded">
                    Remember Me
                </label>
                <a href="{{ route('password.request') }}" class="text-blue-400 hover:underline">Forgot Password?</a>
            </div>

            <button type="submit"
                    class="w-full bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-700 hover:to-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-200 shadow-lg">
                Login
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-400">
            Don’t have an account?
            <a href="{{ route('register') }}" class="text-green-400 hover:underline">Register here</a>
        </p>
    </div>

</body>
</html>
