<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laris - Login</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary-color: #2563EB;
            --primary-dark: #1D4ED8;
            --accent-color: #60a5fa;
            --text-light: #6b7280;
            --text-dark: #1f2937;
        }
        
        body {
            font-family: 'Inter', 'Arial', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            overflow: hidden;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }
        
        .input-field {
            transition: all 0.3s ease;
            border: 1px solid #d1d5db;
        }
        
        .input-field:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .login-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            padding: 1.5rem;
            width: 100%;
            max-width: 380px;
            position: relative;
            overflow: hidden;
        }
        
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color) 0%, var(--accent-color) 100%);
        }
        
        .title {
            color: var(--text-dark);
            font-weight: 700;
            margin-bottom: 0.25rem;
        }
        
        .subtitle {
            margin: 0;
            padding: 0;
            font-size: 14px;
            color: #555;
        }
        
        .footer {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 14px;
            color: #555;
            margin-top: 1rem;
        }
        
        /* Notification styles */
        .notification {
            position: fixed;
            top: 1.5rem;
            right: 1.5rem;
            padding: 1rem 1.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            transform: translateX(150%);
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            z-index: 1000;
            max-width: 350px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .notification.show {
            transform: translateX(0);
        }
        
        .notification.success {
            background-color: var(--primary-color);
            color: white;
        }
        
        .notification.error {
            background-color: rgba(239, 68, 68, 0.9);
            color: white;
        }
        
        .notification-icon {
            margin-right: 0.75rem;
            flex-shrink: 0;
        }
        
        .notification-close {
            margin-left: 1rem;
            cursor: pointer;
            flex-shrink: 0;
            opacity: 0.7;
            transition: opacity 0.2s;
        }
        
        .notification-close:hover {
            opacity: 1;
        }

        /* Responsive adjustments */
        @media (max-width: 480px) {
            .login-card {
                padding: 1.25rem;
            }
        }
    </style>
</head>
<body>
    <!-- Notification container -->
    <div id="notification-container"></div>

    <!-- Login Card -->
    <div class="login-card">
        <div class="mb-4">
            <h2 class="title text-xl text-center">Masuk ke Akun Anda</h2>
            <p class="subtitle text-center">Gunakan kredensial Anda untuk mengakses sistem</p>
        </div>

        <form id="loginForm">
            @csrf
            <div class="mb-3">
                <label class="block text-gray-700 text-sm font-medium mb-2" for="email">Email</label>
                <div class="relative">
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="Masukkan email"
                        class="w-full px-4 py-3 pl-10 input-field rounded-lg focus:outline-none transition"
                        required
                    >
                    <i data-lucide="user" class="absolute left-3 top-3 text-gray-400 w-5 h-5"></i>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-medium mb-2" for="password">Password</label>
                <div class="relative">
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Masukkan password"
                        class="w-full px-4 py-3 pl-10 input-field rounded-lg focus:outline-none transition"
                        required
                    >
                    <i data-lucide="lock" class="absolute left-3 top-3 text-gray-400 w-5 h-5"></i>
                    <i data-lucide="eye" class="absolute right-3 top-3 text-gray-400 w-5 h-5 cursor-pointer" id="togglePassword"></i>
                </div>
            </div>

            <div class="mb-4 flex items-center">
                <input 
                    type="checkbox" 
                    id="remember" 
                    name="remember"
                    class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded"
                >
                <label for="remember" class="ml-2 block text-sm text-gray-700">Ingat saya</label>
            </div>

            <button
                type="submit"
                class="w-full btn-primary font-bold py-3 px-4 rounded-lg focus:outline-none focus:shadow-outline transition"
            >
                Masuk
            </button>
        </form>
    </div>

    {{-- <div class="footer">
        © Copyright 
        <span class="font-medium">
            <img src="/images/doa-ibuk.png" alt="IT Solution Logo" class="footer-logo" />
        </span>
    </div> --}}

    <script>
        // Initialize Lucide icons
        lucide.createIcons();
        
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            
            // Toggle between eye and eye-off icons
            const icon = this;
            if (icon.getAttribute('data-lucide') === 'eye') {
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                icon.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        });

        // Notification system
        function showNotification(type, message) {
            const container = document.getElementById('notification-container');
            const notification = document.createElement('div');
            const iconName = type === 'success' ? 'check-circle' : 'alert-circle';
            
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <div class="notification-icon">
                    <i data-lucide="${iconName}" class="w-5 h-5"></i>
                </div>
                <div class="notification-message flex-1 text-sm font-medium">${message}</div>
                <div class="notification-close">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </div>
            `;
            
            container.appendChild(notification);
            lucide.createIcons();
            
            // Show notification
            setTimeout(() => {
                notification.classList.add('show');
            }, 10);
            
            // Auto-remove after 5 seconds
            const autoRemove = setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => {
                    container.removeChild(notification);
                }, 300);
            }, 5000);
            
            // Manual close
            notification.querySelector('.notification-close').addEventListener('click', () => {
                clearTimeout(autoRemove);
                notification.classList.remove('show');
                setTimeout(() => {
                    container.removeChild(notification);
                }, 300);
            });
        }

        // Example notification functions
        function showError(message) {
            showNotification('error', message);
        }

        function showSuccess(message) {
            showNotification('success', message);
        }

        // Login form submission
        document.getElementById('loginForm').addEventListener('submit', async function (e) {
            e.preventDefault();

            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            try {
                const response = await fetch('/login', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ email, password }),
                });

                const data = await response.json();

                if (!response.ok) {
                    return showError(data.message || 'Login gagal.');
                }

                // Simpan token dan data user
                const user = data?.data?.user ?? {};
                const token = data?.data?.token ?? '';

                localStorage.setItem('token', token);
                localStorage.setItem('role', user.role ?? '');
                localStorage.setItem('user_id', user.id ?? '');
                localStorage.setItem('name', user.name ?? '');

                const userRole = user.role ?? '';

                // Simpan outlet jika tersedia
                if (user.outlet?.id) {
                    localStorage.setItem('outlet_name', user.outlet.name ?? '');
                    localStorage.setItem('outlet_id', user.outlet.id);
                }

                // Jika ada data shift, simpan juga
                if (user.last_shift?.id) {
                    localStorage.setItem('shift_id', user.last_shift.id);
                    localStorage.setItem('shift_data', JSON.stringify(user.last_shift));
                }

                // Arahkan ke halaman sesuai role
                if (userRole === 'kasir') {
                    showSuccess('Login berhasil! Mengarahkan ke POS...');
                    setTimeout(() => window.location.href = '/pos', 1500);
                } else {
                    showSuccess('Login berhasil! Mengarahkan ke dashboard...');
                    setTimeout(() => window.location.href = '/dashboard', 1500);
                }

            } catch (error) {
                console.error('Login error:', error);
                showError('Tidak dapat terhubung ke server. Periksa koneksi Anda.');
            }
        });

    </script>
</body>
{{-- login / --}}
</html>