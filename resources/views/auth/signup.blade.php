<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Signup | Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
    <h2 class="text-2xl font-bold text-center mb-6">Create Account</h2>

    <form method="POST" action="{{ route('signup.post') }}">
        @csrf

        <!-- Name -->
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Name</label>
            <input type="text" name="name" required
                   class="w-full border rounded-lg px-3 py-2">
        </div>

        <!-- Email -->
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" required
                   class="w-full border rounded-lg px-3 py-2">
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full border rounded-lg px-3 py-2">
        </div>
        <div class="mb-4">
    <label class="block text-sm font-medium mb-1">User Type</label>

    <select name="user_level" required
            class="w-full border rounded-lg px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <option value="">Select User Type</option>
        <option value="1">Super Admin</option>
        <option value="2">Admin</option>
        <option value="3">Sales</option>
    </select>
</div>


        <button type="submit"
                class="w-full bg-indigo-600 text-white py-2 rounded-lg">
            Signup
        </button>
    </form>

    <p class="text-center mt-4 text-sm">
        Already have account?
        <a href="{{ route('login') }}" class="text-indigo-600">Login</a>
    </p>
</div>

</body>
</html>
