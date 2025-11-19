<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Barangay Watch System</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #6dd5fa, #8e2de2);
            font-family: 'Poppins', sans-serif;
        }
        .login-box {
            background: #fff;
            padding: 2.5rem;
            border-radius: 12px;
            width: 380px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            transition: transform 0.3s ease;
        }
        .login-box:hover { transform: scale(1.02); }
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

    <div class="login-box text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-8">Login Form</h2>

        @if (session('status'))
            <div class="mb-4 text-green-600 text-center font-medium">{{ session('status') }}</div>
        @endif

        @if (session('success'))
            <div class="mb-4 text-green-600 text-center font-medium">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div class="text-left">
                <label for="email" class="block text-gray-700 font-medium mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700" />
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="text-left">
                <label for="password" class="block text-gray-700 font-medium mb-1">Password</label>
                <input id="password" type="password" name="password" required
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700" />
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- ✅ Updated Forgot Password link -->
           <div class="text-right -mt-2 mb-3">
                <a href="{{ route('password.simple.request') }}" class="text-sm text-blue-600 hover:underline">
                        Forgot Password?
                 </a>
            </div>

            <button type="submit"
                    class="w-full gradient-btn text-white py-2 rounded-md font-semibold shadow-md">
                LOGIN
            </button>
        </form>

        @if (Route::has('register'))
            <p class="mt-6 text-center text-sm text-gray-700">
                Not a member?
                <a href="{{ route('register') }}" class="text-blue-600 hover:underline font-medium">
                    Signup now
                </a>
            </p>
        @endif
    </div>

</body>
</html>
