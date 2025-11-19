<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | Barangay Watch System</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #6dd5fa, #8e2de2);
            font-family: 'Poppins', sans-serif;
        }
        .box {
            background: #fff;
            padding: 2.5rem;
            border-radius: 12px;
            width: 380px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            transition: transform 0.3s ease;
        }
        .box:hover { transform: scale(1.02); }
        .gradient-btn {
            background: linear-gradient(to right, #00c6ff, #8e2de2);
            transition: opacity 0.3s ease;
        }
        .gradient-btn:hover { opacity: 0.9; }
        input:focus {
            border-color: #8e2de2;
            box-shadow: 0 0 0 3px rgba(142, 45, 226, 0.3);
            outline: none;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center">

    <div class="box text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Forgot Password</h2>
        <p class="text-gray-600 mb-6 text-sm">Enter your email and new password below.</p>

        @if (session('success'))
            <div class="mb-4 text-green-600 font-medium">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="mb-4 text-red-600 font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.simple.store') }}" class="space-y-5">
            @csrf

            <div class="text-left">
                <label for="email" class="block text-gray-700 font-medium mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700" />
            </div>

            <div class="text-left">
                <label for="password" class="block text-gray-700 font-medium mb-1">New Password</label>
                <input id="password" type="password" name="password" required
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700" />
            </div>

            <div class="text-left">
                <label for="password_confirmation" class="block text-gray-700 font-medium mb-1">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700" />
            </div>

            <button type="submit"
                    class="w-full gradient-btn text-white py-2 rounded-md font-semibold shadow-md">
                Update Password
            </button>

            <p class="mt-4 text-sm text-gray-600">
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline">← Back to Login</a>
            </p>
        </form>
    </div>

</body>
</html>
