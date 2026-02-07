<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PMB - Penerimaan Mahasiswa Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 font-sans">
    <div class="min-h-screen flex items-center justify-center py-12 px-4">
        <div class="max-w-5xl mx-auto bg-white shadow-2xl rounded-2xl overflow-hidden">
            <!-- Hero Section -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-16 px-8 text-center">
                <h1 class="text-5xl font-extrabold mb-4 drop-shadow-lg">Selamat Datang di PMB</h1>
                <p class="text-xl mb-6 opacity-90">Penerimaan Mahasiswa Baru Universitas XYZ</p>
                <div class="flex justify-center">
                    <svg class="w-16 h-16 text-white opacity-80" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.84L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.84l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
                    </svg>
                </div>
            </div>
            
            <!-- Content Section -->
            <div class="p-8">
                <section class="mb-8">
                    <h2 class="text-2xl font-semibold text-gray-800 mb-4">Bergabunglah dengan Kami!</h2>
                    <p class="text-gray-600 mb-4 leading-relaxed">
                        Proses penerimaan mahasiswa baru dirancang untuk memudahkan calon mahasiswa dalam mendaftar dan memulai perjalanan pendidikan mereka. Dapatkan akses ke informasi lengkap tentang program studi, jadwal ujian, dan panduan pendaftaran.
                    </p>
                    <p class="text-gray-600 leading-relaxed">
                        Jangan lewatkan kesempatan ini untuk menjadi bagian dari komunitas akademik yang inovatif dan berprestasi.
                    </p>
                </section>
                
                <!-- Buttons -->
                <div class="flex justify-center space-x-6">
                    <a href="/login">
                        <button class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transform hover:scale-105 transition duration-300 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                            </svg>
                            Login
                        </button>
                    </a>
                    <a href="/register-mahasiswa">
                        <button class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transform hover:scale-105 transition duration-300 flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1z"/>
                            </svg>
                            Register
                        </button>
                    </a>
                </div>
            </div>
            
            <!-- Footer -->
            <footer class="bg-gray-50 py-4 px-8 text-center text-gray-500 text-sm">
                <p>&copy; 2023 Universitas XYZ. Semua hak dilindungi.</p>
            </footer>
        </div>
    </div>
</body>
</html>