<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - GameStore</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center h-screen">

  <form method="POST" action="{{ route('login') }}" class="bg-white p-6 rounded-lg shadow-md w-80">
    @csrf
    <h2 class="text-2xl font-bold mb-4 text-center">Login</h2>

    @error('email')
      <div class="bg-red-100 text-red-600 p-2 mb-3 rounded">{{ $message }}</div>
    @enderror

    <label class="block mb-2 text-sm font-semibold text-gray-600">Email</label>
    <input type="email" name="email" class="w-full border p-2 rounded mb-3" required>

    <label class="block mb-2 text-sm font-semibold text-gray-600">Password</label>
    <input type="password" name="password" class="w-full border p-2 rounded mb-4" required>

    <button type="submit" class="bg-blue-600 text-white w-full py-2 rounded hover:bg-blue-700">
      Login
    </button>

    <p class="text-sm text-center mt-3">Belum punya akun? 
      <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Register</a>
    </p>
  </form>

</body>
</html>
