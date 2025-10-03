<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aktifkan Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-gradient-to-b from-blue-800 to-white-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-lg shadow-lg w-96 transform transition-all hover:scale-105">
        <h1 class="text-2xl font-extrabold text-center mb-6 text-blue-600">Aktifkan Akun</h1>
        <p class="text-xs font-medium text-gray-400">Cek token yang terkirim pada email anda</p><br>
        <form action="{{ route('verify') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="verify_key" class="block text-sm font-medium text-gray-700">Masukan Token</label>
                <input type="text" id="token" name="verify_key"
                    class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-500 focus:border-blue-500 p-2 transition duration-200 hover:border-blue-400"
                    required>
            </div>
            <button type="submit"
                class="w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 rounded-md transition duration-200 transform hover:scale-105">Aktifkan</button>
        </form>
    </div>

    <!-- Modal Success -->
    @if (session('registerSuccess'))
        <div x-data="{ open: true }" x-show="open"
            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-lg w-80 p-6 transform transition-all duration-300"
                x-show.transition.opacity.duration.300ms="open">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold text-green-600">Sukses!</h2>
                    <button @click="open = false" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>
                <p class="text-sm text-gray-700">{{ session('registerSuccess') }}</p>
                <div class="mt-6 text-right">
                    <button @click="open = false"
                        class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-md transition duration-200">Tutup</button>
                </div>
            </div>
        </div>
    @endif

</body>

</html>
