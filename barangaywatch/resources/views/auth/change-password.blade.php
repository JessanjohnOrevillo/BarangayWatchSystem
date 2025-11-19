<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password | Barangay Watch System</title>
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
    </style>
</head>

<body class="min-h-screen flex items-center justify-center">

    <div class="box text-center">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Change Password</h2>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.update.simple') }}" class="space-y-4 text-left">
            @csrf

            <div>
                <label class="block text-gray-700 font-medium mb-1">Email</label>
                <input type="email" name="email" required
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700" />
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Old Password</label>
                <input type="password" name="old_password" required
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700" />
                @error('old_password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">New Password</label>
                <input type="password" name="new_password" required
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700" />
                @error('new_password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Confirm New Password</label>
                <input type="password" name="new_password_confirmation" required
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700" />
            </div>

            <button type="submit"
                    class="w-full gradient-btn text-white py-2 rounded-md font-semibold shadow-md">
                Update Password
            </button>

            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline text-sm">
                    ← Back to Login
                </a>
            </div>
        </form>
    </div>

</body>
</html>
