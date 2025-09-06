<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen">
   {{-- Navbar --}}
    @include('partials.navbar')
    
    <div class="w-full max-w-md mx-auto bg-white rounded-xl shadow-lg p-8 mt-10">
        <h1 class="text-2xl font-bold text-blue-700 mb-6 text-center">My Profile</h1>

        @if(session('message'))
            <div class="mb-4 text-center text-green-600 font-semibold">{{ session('message') }}</div>
        @endif

        <form method="POST" action="{{ route('user.profile.update') }}" class="space-y-6">
            @csrf
            <div>
                <label class="block font-semibold mb-1">Name</label>
                <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" class="border rounded p-2 w-full" required>
                @error('first_name')
                    <div class="text-red-500 text-sm">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label class="block font-semibold mb-1">Name</label>
                <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" class="border rounded p-2 w-full" required>
                @error('last_name')
                    <div class="text-red-500 text-sm">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label class="block font-semibold mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="border rounded p-2 w-full" required>
                @error('email')
                    <div class="text-red-500 text-sm">{{ $message }}</div>
                @enderror
            </div>
            <div class="flex justify-between mt-6">
                <a href="{{ url('/user/products') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Back</a>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update Profile</button>
            </div>
        </form>
    </div>

</body>
</html>
