<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Warung Laravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
</head>
<body class="bg-gray-900 flex items-center justify-center h-screen font-sans">
    <div class="relative w-full max-w-md p-8">
        <!-- Decorative element -->
        <div class="absolute -top-10 -left-10 w-40 h-40 bg-blue-500 rounded-full blur-3xl opacity-20"></div>
        <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-purple-500 rounded-full blur-3xl opacity-20"></div>

        <form action="{{ route('login.post') }}" method="POST" class="relative bg-gray-800/80 backdrop-blur-xl p-10 rounded-3xl shadow-2xl border border-gray-700">
            @csrf
            <div class="text-center mb-8">
                <h2 class="text-4xl font-black text-white mb-2">Selamat Datang</h2>
                <p class="text-gray-400">Silakan masuk ke akun Anda</p>
            </div>

            @if(session('error'))
                <div class="bg-red-500/10 border border-red-500 text-red-400 p-4 rounded-xl text-sm mb-6 text-center">
                    {{ session('error') }}
                </div>
            @endif
            
            <div class="space-y-5">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-1">Email / No HP</label>
                    <input type="text" name="email" id="email" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition" required>
                </div>
                
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-1">Password</label>
                    <input type="password" name="password" id="password" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition" required>
                </div>
            </div>
            
            <button type="submit" id="btnLogin" class="w-full mt-8 bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 px-4 rounded-xl shadow-lg hover:shadow-blue-500/30 transition duration-300 flex items-center justify-center gap-2">
                <span id="btnText">Masuk ke Admin</span>
                <svg id="loadingSpinner" class="hidden animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
        </form>
    </div>

    <script>
        document.querySelector('form').addEventListener('submit', function() {
            const btn = document.getElementById('btnLogin');
            const text = document.getElementById('btnText');
            const spinner = document.getElementById('loadingSpinner');
            
            btn.disabled = true;
            btn.classList.add('opacity-70', 'cursor-not-allowed');
            text.innerText = 'Mohon Tunggu...';
            spinner.classList.remove('hidden');
        });
    </script>
</body>
</html>