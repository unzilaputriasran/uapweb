<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    @vite('resources/css/app.css')
</head>

<body class="min-h-screen flex items-center justify-center"
      style="background-color:#D9CFC4">

<div class="flex gap-10">

    <!-- REGISTER CARD -->
    <form method="POST" action="/register"
          class="bg-white w-[360px] p-8 rounded-2xl shadow-lg">
        @csrf

        <h1 class="text-2xl font-semibold mb-2 text-gray-800">
            Create Account
        </h1>
        <p class="text-sm text-gray-500 mb-6">
            Sign up to manage your coffee shop
        </p>

        <!-- NAME -->
        <div class="mb-4">
            <label class="text-sm text-gray-700">Full Name</label>
            <input type="text" name="name"
                   class="w-full mt-1 px-4 py-2 border rounded-md
                          focus:outline-none focus:ring-1 focus:ring-[#6F4E37]"
                   placeholder="Your name" required>
        </div>

        <!-- EMAIL -->
        <div class="mb-4">
            <label class="text-sm text-gray-700">Email</label>
            <input type="email" name="email"
                   class="w-full mt-1 px-4 py-2 border rounded-md
                          focus:outline-none focus:ring-1 focus:ring-[#6F4E37]"
                   placeholder="you@example.com" required>
        </div>

        <!-- PASSWORD -->
        <div class="mb-6">
            <label class="text-sm text-gray-700">Password</label>
            <input type="password" name="password"
                   class="w-full mt-1 px-4 py-2 border rounded-md
                          focus:outline-none focus:ring-1 focus:ring-[#6F4E37]"
                   placeholder="********" required>
        </div>

        <!-- BUTTON -->
        <button type="submit"
                class="w-full py-2 rounded-md text-white font-medium
                       bg-[#6F4E37] hover:bg-[#5c3f2c] transition">
            Sign Up
        </button>

        <!-- LINK -->
        <p class="text-sm text-center mt-5 text-gray-600">
            Already have an account?
            <a href="/login" class="font-medium text-[#6F4E37]">
                Login
            </a>
        </p>
    </form>

</div>

</body>
</html>
