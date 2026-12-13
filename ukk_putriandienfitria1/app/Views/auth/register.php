<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SIPERAL</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Gradient Text */
        .gradient-text {
            background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 50%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Subtle Background Pattern */
        .pattern-bg {
            background-color: #fafafa;
            background-image: 
                radial-gradient(circle at 20% 30%, rgba(236, 72, 153, 0.04) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(139, 92, 246, 0.04) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(59, 130, 246, 0.03) 0%, transparent 50%);
        }

        /* Smooth Transitions */
        * {
            transition: all 0.3s ease;
        }
    </style>
</head>
<body class="pattern-bg min-h-screen flex items-center justify-center p-4">
    
    <div class="w-full max-w-2xl my-8">
        <!-- Logo/Header - Clean & Minimal -->
        <div class="text-center mb-10">
            <!-- Icon with gradient -->
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-pink-500 via-purple-500 to-blue-500 rounded-2xl shadow-sm mb-5">
                <i class="fas fa-user-plus text-white text-2xl"></i>
            </div>
            
            <!-- Title -->
            <h1 class="text-3xl font-bold text-gray-800 mb-1">SIPERAL</h1>
            <p class="text-gray-500 text-sm font-medium">Sistem Peminjaman Peralatan</p>
        </div>

        <!-- Register Card - Clean White Card -->
        <div class="bg-white rounded-2xl shadow-sm p-8 border border-gray-100">
            <h2 class="text-2xl font-bold gradient-text mb-8 text-center">Daftar Akun Baru</h2>

            <!-- Flash Messages - Clean Design -->
            <?php if(session()->getFlashdata('error')): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-start">
                <i class="fas fa-exclamation-circle mr-3 mt-0.5 text-red-500"></i>
                <span class="text-sm"><?= session()->getFlashdata('error') ?></span>
            </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/registerProcess') ?>" method="POST" class="space-y-5">
                <?= csrf_field() ?>

                <div class="grid md:grid-cols-2 gap-5">
                    <!-- Nama Lengkap -->
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-medium mb-2 text-sm">
                            Nama Lengkap
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400 text-sm"></i>
                            </div>
                            <input type="text" name="name" value="<?= old('name') ?>" 
                                   class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent focus:bg-white"
                                   placeholder="Masukkan nama lengkap" required>
                        </div>
                        <?php if(isset($errors['name'])): ?>
                            <p class="text-red-500 text-xs mt-2 ml-1"><?= $errors['name'] ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Email -->
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-medium mb-2 text-sm">
                            Email
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400 text-sm"></i>
                            </div>
                            <input type="email" name="email" value="<?= old('email') ?>" 
                                   class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent focus:bg-white"
                                   placeholder="nama@email.com" required>
                        </div>
                        <?php if(isset($errors['email'])): ?>
                            <p class="text-red-500 text-xs mt-2 ml-1"><?= $errors['email'] ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- No HP -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2 text-sm">
                            No. HP
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fas fa-phone text-gray-400 text-sm"></i>
                            </div>
                            <input type="text" name="no_hp" value="<?= old('no_hp') ?>" 
                                   class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent focus:bg-white"
                                   placeholder="08xxxxxxxxxx" required>
                        </div>
                        <?php if(isset($errors['no_hp'])): ?>
                            <p class="text-red-500 text-xs mt-2 ml-1"><?= $errors['no_hp'] ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Alamat -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2 text-sm">
                            Alamat
                        </label>
                        <div class="relative">
                            <div class="absolute top-3 left-0 pl-3.5 pointer-events-none">
                                <i class="fas fa-map-marker-alt text-gray-400 text-sm"></i>
                            </div>
                            <textarea name="alamat" rows="3"
                                      class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent resize-none focus:bg-white"
                                      placeholder="Masukkan alamat lengkap" required><?= old('alamat') ?></textarea>
                        </div>
                        <?php if(isset($errors['alamat'])): ?>
                            <p class="text-red-500 text-xs mt-2 ml-1"><?= $errors['alamat'] ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2 text-sm">
                            Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400 text-sm"></i>
                            </div>
                            <input type="password" name="password" id="password"
                                   class="w-full pl-11 pr-12 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent focus:bg-white"
                                   placeholder="Minimal 6 karakter" required>
                            <!-- Toggle Password Button -->
                            <button type="button" onclick="togglePassword('password', 'toggleIcon1')" 
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600">
                                <i class="fas fa-eye" id="toggleIcon1"></i>
                            </button>
                        </div>
                        <?php if(isset($errors['password'])): ?>
                            <p class="text-red-500 text-xs mt-2 ml-1"><?= $errors['password'] ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2 text-sm">
                            Konfirmasi Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400 text-sm"></i>
                            </div>
                            <input type="password" name="confirm_password" id="confirm_password"
                                   class="w-full pl-11 pr-12 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent focus:bg-white"
                                   placeholder="Ulangi password" required>
                            <!-- Toggle Password Button -->
                            <button type="button" onclick="togglePassword('confirm_password', 'toggleIcon2')" 
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600">
                                <i class="fas fa-eye" id="toggleIcon2"></i>
                            </button>
                        </div>
                        <?php if(isset($errors['confirm_password'])): ?>
                            <p class="text-red-500 text-xs mt-2 ml-1"><?= $errors['confirm_password'] ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Register Button - Gradient Clean -->
                <button type="submit" 
                        class="w-full bg-gradient-to-r from-pink-500 via-purple-500 to-blue-500 text-white font-semibold py-3.5 rounded-xl hover:shadow-lg hover:shadow-purple-200 transform hover:scale-[1.02] mt-6">
                    Daftar Sekarang
                </button>
            </form>

            <!-- Divider -->
            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-100"></div>
                </div>
                <div class="relative flex justify-center text-xs">
                    <span class="px-3 bg-white text-gray-400">atau</span>
                </div>
            </div>

            <!-- Login Link - Clean -->
            <div class="text-center">
                <p class="text-gray-600 text-sm">
                    Sudah punya akun? 
                    <a href="<?= base_url('auth/login') ?>" class="gradient-text font-semibold hover:underline">
                        Masuk di sini
                    </a>
                </p>
            </div>
        </div>

        <!-- Footer - Minimal -->
        <div class="text-center mt-8">
            <p class="text-gray-400 text-xs flex items-center justify-center">
                <i class="fas fa-shield-alt mr-1.5"></i>
                Data Anda Aman & Terenkripsi
            </p>
        </div>
    </div>

    <!-- JavaScript for Toggle Password -->
    <script>
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const toggleIcon = document.getElementById(iconId);
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>

</body>
</html>