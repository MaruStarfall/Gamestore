<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register - GameStore</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center h-screen">

  <form method="POST" action="{{ route('register') }}" class="bg-white p-6 rounded-lg shadow-md w-80">
    @csrf
    <h2 class="text-2xl font-bold mb-4 text-center">Register</h2>

    @error('email')
      <div class="bg-red-100 text-red-600 p-2 mb-3 rounded">{{ $message }}</div>
    @enderror

    <label class="block mb-2 text-sm font-semibold text-gray-600">Nama</label>
    <input type="text" name="name" class="w-full border p-2 rounded mb-3" required>

    <label class="block mb-2 text-sm font-semibold text-gray-600">Email</label>
    <input type="email" name="email" class="w-full border p-2 rounded mb-3" required>

    <label class="block mb-2 text-sm font-semibold text-gray-600">Password</label>
    <input type="password" name="password" class="w-full border p-2 rounded mb-3" required>

    <label class="block mb-2 text-sm font-semibold text-gray-600">Konfirmasi Password</label>
    <input type="password" name="password_confirmation" class="w-full border p-2 rounded mb-4" required>

    <button type="submit" class="bg-green-600 text-white w-full py-2 rounded hover:bg-green-700">
      Register
    </button>

    <p class="text-sm text-center mt-3">Sudah punya akun?
      <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login</a>
    </p>
  </form>

</body>
</html>
