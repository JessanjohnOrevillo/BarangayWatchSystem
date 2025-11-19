<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #6dd5fa, #8e2de2);
            font-family: 'Poppins', sans-serif;
        }
        .form-box {
            background: #fff;
            padding: 2.5rem;
            border-radius: 12px;
            width: 380px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            transition: transform 0.3s ease;
        }
        .form-box:hover {
            transform: scale(1.02);
        }
        .gradient-btn {
            background: linear-gradient(to right, #00c6ff, #8e2de2);
            transition: opacity 0.3s ease;
        }
        .gradient-btn:hover {
            opacity: 0.9;
        }
        input:focus {
            border-color: #8e2de2;
            box-shadow: 0 0 0 3px rgba(142, 45, 226, 0.3);
            outline: none;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center">

    <div class="form-box text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-8">Complete Your Profile</h2>
        <p class="text-gray-600 mb-6 text-center">Please fill in your details to complete your registration.</p>

        @if(session('success'))
            <div class="mb-4 text-green-600 text-center font-medium">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('residents.storeDetails') }}" method="POST" class="space-y-5">
            @csrf

            <div class="text-left">
                <label class="block text-gray-700 font-medium mb-1">First Name</label>
                <input type="text" name="first_name" value="{{ old('first_name') }}" required
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700">
                @error('first_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="text-left">
                <label class="block text-gray-700 font-medium mb-1">Last Name</label>
                <input type="text" name="last_name" value="{{ old('last_name') }}" required
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700">
                @error('last_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="text-left">
                <label class="block text-gray-700 font-medium mb-1">Contact</label>
                <input type="text" name="contact" value="{{ old('contact') }}"
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700">
                @error('contact')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="text-left">
                <label class="block text-gray-700 font-medium mb-1">Address</label>
                <input type="text" name="address" value="{{ old('address') }}" required
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700">
                @error('address')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full gradient-btn text-white py-2 rounded-md font-semibold shadow-md flex items-center justify-center gap-2">
                Save Profile
            </button>
        </form>
    </div>

</body>
</html>
