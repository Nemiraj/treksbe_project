<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-soft-gradient {
            background-color: #f8fafc;
            background-image: radial-gradient(at 0% 0%, rgba(79, 70, 229, 0.05) 0px, transparent 50%), 
                              radial-gradient(at 100% 100%, rgba(99, 102, 241, 0.05) 0px, transparent 50%);
        }
    </style>
</head>
<body class="bg-soft-gradient min-h-screen flex items-center justify-center p-6">

<div class="w-full max-w-md">

    <div class="text-center mb-8">
        <h1 class="text-2xl font-extrabold text-slate-900">Welcome Back</h1>
        <p class="text-slate-500 text-sm mt-1">Sign in to your admin dashboard</p>
    </div>

    <div class="bg-white rounded-[2rem] shadow-[0_20px_50px_rgba(0,0,0,0.1)] p-10">

        <!-- Success message -->
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Error message -->
        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" class="space-y-6">
            @csrf

            <!-- Email -->
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full bg-slate-50 border rounded-xl px-4 py-3.5 text-sm">
            </div>

            <!-- Password -->
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Password</label>
                <input type="password" name="password" required
                       class="w-full bg-slate-50 border rounded-xl px-4 py-3.5 text-sm">
            </div>

            <button type="submit"
                    class="w-full bg-slate-900 hover:bg-indigo-600 text-white font-bold py-4 rounded-xl">
                Sign In
            </button>
        </form>

        <!-- Signup link -->
        <p class="text-center text-sm mt-6">
            Don't have account?
            <a href="{{ route('signup') }}" class="text-indigo-600 font-semibold">Create Account</a>
        </p>

    </div>
</div>

</body>
</html>
