<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">
        <div class="w-full max-w-5xl bg-white shadow-2xl rounded-2xl overflow-hidden flex flex-col md:flex-row">

            <!-- LEFT: LOGIN FORM -->
            <div class="w-full md:w-1/2 px-10 py-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-6 animate-fadeIn">Sign in</h2>

                <!-- Social login buttons -->
                <div class="flex gap-4 mb-6 justify-center animate-fadeIn delay-150">
                    <!-- Facebook -->
                    <button class="w-11 h-11 flex items-center justify-center border rounded-full text-blue-600 hover:bg-blue-50 transition-all duration-300">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M22 12c0-5.522-4.477-10-10-10S2 6.478 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.988H7.898v-2.89h2.54V9.797c0-2.507 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.463h-1.26c-1.243 0-1.63.771-1.63 1.562v1.875h2.773l-.443 2.89h-2.33V21.88C18.343 21.128 22 16.991 22 12z"/>
                        </svg>
                    </button>

                    <!-- Google -->
                    <button class="w-11 h-11 flex items-center justify-center border rounded-full text-red-500 hover:bg-red-50 transition-all duration-300">
                        <svg class="w-5 h-5" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M21.35 11.1h-9.17v2.92h5.29c-.23 1.45-1.58 4.25-5.29 4.25-3.18 0-5.77-2.62-5.77-5.84s2.59-5.84 5.77-5.84c1.81 0 3.02.77 3.71 1.43l2.53-2.48C16.89 3.95 14.47 3 12 3 6.48 3 2 7.48 2 13s4.48 10 10 10c5.77 0 9.59-4.05 9.59-9.76 0-.66-.07-1.14-.24-1.64z"/>
                        </svg>
                    </button>

                    <!-- LinkedIn -->
                    <button class="w-11 h-11 flex items-center justify-center border rounded-full text-sky-600 hover:bg-sky-50 transition-all duration-300">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 0h-14c-2.761 0-5 2.238-5 5v14c0 2.762 2.239 5 5 5h14c2.762 0 5-2.238 5-5v-14c0-2.762-2.238-5-5-5zm-11 19h-3v-10h3v10zm-1.5-11.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.784 1.764-1.75 1.764zm13.5 11.268h-3v-5.356c0-1.276-.024-2.918-1.777-2.918-1.779 0-2.049 1.39-2.049 2.828v5.446h-3v-10h2.881v1.367h.041c.402-.761 1.384-1.562 2.848-1.562 3.048 0 3.606 2.006 3.606 4.615v5.58z"/>
                        </svg>
                    </button>
                </div>

                <p class="text-sm text-gray-400 mb-6 text-center animate-fadeIn delay-300">atau gunakan akun anda</p>

                <!-- Notifikasi error custom -->
                @if ($errors->any())
                    <div class="mb-4 p-3 text-red-700 bg-red-100 border border-red-400 rounded animate-fadeIn delay-350">
                        The username or password you entered is incorrect.
                    </div>
                @endif

                <!-- FORM -->
                <form method="POST" action="{{ route('login') }}" class="space-y-4 animate-fadeIn delay-450">
                    @csrf
                    <input type="email" name="email" placeholder="Email"
                        class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <input type="password" name="password" placeholder="Password"
                        class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400">

                    <div class="flex justify-between items-center text-sm">
                        <a href="{{ route('password.request') }}" class="text-gray-500 hover:text-blue-600">
                            Lupa kata sandi anda?
                        </a>
                    </div>

                    <!-- LOGIN button -->
                    <button type="submit"
                        class="w-full py-3 bg-blue-500 text-black font-semibold rounded-full shadow-md hover:bg-blue-600 hover:scale-105 transition transform duration-300">
                        LOGIN
                    </button>

                    <!-- Register link -->
                    <p class="text-center text-sm text-gray-600 mt-4">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">
                            Daftar sekarang
                        </a>
                    </p>
                </form>
            </div>

            <!-- RIGHT: WELCOME PANEL -->
            <div class="w-full md:w-1/2 bg-gradient-to-br from-green-400 to-green-600 flex flex-col items-center justify-center text-center text-white px-8 py-12 animate-fadeIn delay-600">
                <h2 class="text-3xl font-bold mb-4">Halo, Teman!</h2>
                <p class="mb-6">Daftarkan diri anda dan mulai gunakan layanan kami segera</p>
                <a href="{{ route('register') }}"
                   class="px-6 py-3 border-2 border-white rounded-full font-semibold hover:bg-white hover:text-green-600 transition-all duration-300">
                    SIGN UP
                </a>
            </div>
        </div>
    </div>

    <!-- Animasi fade-in Tailwind -->
    <style>
        .animate-fadeIn {
            opacity: 0;
            animation: fadeIn 0.8s forwards;
        }
        .animate-fadeIn.delay-150 { animation-delay: 0.15s; }
        .animate-fadeIn.delay-300 { animation-delay: 0.3s; }
        .animate-fadeIn.delay-350 { animation-delay: 0.35s; }
        .animate-fadeIn.delay-450 { animation-delay: 0.45s; }
        .animate-fadeIn.delay-600 { animation-delay: 0.6s; }

        @keyframes fadeIn {
            to { opacity: 1; }
        }
    </style>
</x-guest-layout>
