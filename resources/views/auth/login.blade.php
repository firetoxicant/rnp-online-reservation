<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Log In</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-primary": "#ffffff",
                        "surface-dim": "#dadada",
                        "surface-tint": "#456800",
                        "on-secondary-fixed": "#1d1d00",
                        "surface-variant": "#e2e2e2",
                        "on-surface-variant": "#414753",
                        "on-tertiary": "#ffffff",
                        "surface-container": "#eeeeee",
                        "surface": "#f9f9f9",
                        "error": "#ba1a1a",
                        "outline": "#717785",
                        "background": "#f9f9f9",
                        "surface-bright": "#f9f9f9",
                        "outline-variant": "#c1c6d5",
                        "inverse-primary": "#a5d659",
                        "on-surface": "#1a1c1c",
                        "on-error-container": "#93000a",
                        "on-tertiary-fixed-variant": "#424a34",
                        "secondary-fixed": "#e9e78b",
                        "tertiary-fixed-dim": "#c2caae",
                        "secondary-container": "#e6e488",
                        "error-container": "#ffdad6",
                        "on-tertiary-fixed": "#171e0c",
                        "tertiary-container": "#70785f",
                        "inverse-surface": "#2f3131",
                        "on-background": "#1a1c1c",
                        "on-secondary": "#ffffff",
                        "primary-fixed-dim": "#a5d659",
                        "secondary-fixed-dim": "#cdcb72",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-container": "#faffe9",
                        "secondary": "#626113",
                        "on-primary-fixed-variant": "#334f00",
                        "primary": "#436600",
                        "surface-container-low": "#f3f3f4",
                        "on-secondary-container": "#676517",
                        "on-secondary-fixed-variant": "#4a4900",
                        "inverse-on-surface": "#f0f1f1",
                        "on-tertiary-container": "#faffe8",
                        "surface-container-highest": "#e2e2e2",
                        "tertiary": "#575f48",
                        "primary-container": "#568102",
                        "on-error": "#ffffff",
                        "tertiary-fixed": "#dee6c9",
                        "primary-fixed": "#c0f372",
                        "on-primary-fixed": "#121f00",
                        "surface-container-high": "#e8e8e8"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.5rem",
                        "lg": "0.75rem",
                        "xl": "1rem",
                        "full": "9999px"
                    },
                    "fontFamily": {
                        "headline": ["Inter"],
                        "display": ["Inter"],
                        "body": ["Inter"],
                        "label": ["Inter"]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            vertical-align: middle;
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
    </style>
</head>

<body class="bg-surface text-on-surface font-body antialiased">
    <main class="h-screen flex items-center justify-center relative overflow-hidden p-4">
        <div class="absolute inset-0 z-0">
            <img alt="Luxury transport fleet background" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCwnVMRvtDhW_FfXVXXNlJSOOFRTmHGZnvFjbvhxcgh3e6w9m_nyW49az_rDTd25BXwoYGtGWBYt6ZNYxrjU3AY2-Xw9WM5xkqT_NtcGWjJXqKwlqSn1WEBhHBbhzjmGe_v9kvJq4dgbbmXrLtQlc-0VhdFswzjTgxL6jRF_DlCHbsejhfbo7q1VJJ-PtcErfl32V3mpI7riaDzkByMGAsdX-d0iUZrR9XM1-BhoKleNuYLSSvPEiGk"/>
            <div class="absolute inset-0 bg-gradient-to-tr from-primary/30 to-background/50"></div>
        </div>

        <div class="relative z-10 w-full max-w-[1100px] max-h-[95vh] bg-transparent md:max-h-[90vh] grid md:grid-cols-2 shadow-2xl rounded-xl overflow-hidden bg-surface-container-lowest">
        
            <div class="hidden md:flex flex-col justify-between p-8 text-white bg-transparent backdrop-blur-sm border-r border-white/10 overflow-y-auto">
                <div class="mb-6">
                    <div class="flex items-center gap-2 mb-4 text-white">
                        <span class="material-symbols-outlined text-3xl">flight_takeoff</span>
                        <span class="text-xl font-bold tracking-tight">VoyageEase</span>
                    </div>
                    <h1 class="text-3xl font-bold mb-3 leading-tight">Jelajahi Dunia Bersama Kami</h1>
                    <p class="text-base text-white/90 font-light leading-relaxed">
                        Temukan destinasi impian Anda dengan penawaran eksklusif dan kemudahan pemesanan dalam satu genggaman.
                    </p>
                </div>
                <div class="flex flex-col gap-3">
                    <div class="flex items-center gap-3 bg-white/10 px-4 py-2 rounded-lg border border-white/20 w-fit">
                        <span class="material-symbols-outlined text-white text-sm">verified</span>
                        <span class="text-xs font-medium">Mitra Terpercaya</span>
                    </div>
                    <div class="flex items-center gap-3 bg-white/10 px-4 py-2 rounded-lg border border-white/20 w-fit">
                        <span class="material-symbols-outlined text-white text-sm">support_agent</span>
                        <span class="text-xs font-medium">Layanan 24/7</span>
                    </div>
                </div>
            </div>

            <section class="bg-surface-container-lowest p-6 md:p-8 flex flex-col justify-center overflow-y-auto max-h-full">
                <div class="w-full max-w-sm mx-auto my-auto">
                    <div class="md:hidden flex items-center gap-2 mb-6 text-primary">
                        <span class="material-symbols-outlined text-2xl">flight_takeoff</span>
                        <span class="text-lg font-bold">VoyageEase</span>
                    </div>
                    
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-on-surface mb-2">Log In ke Akun Anda</h2>
                        <p class="text-sm text-on-surface-variant leading-relaxed">
                            Nikmati kemudahan reservasi hotel, tiket pesawat, dan lainnya
                        </p>
                    </div>

                    <form action="/login" method="POST" class="space-y-4" id="loginForm">
                        @csrf
                        <div class="space-y-1">
                            <label class="text-xs font-semibold text-on-surface-variant block px-1" for="identifier">
                                Email atau Nomor Handphone
                            </label>
                            <input name="email" class="w-full h-11 px-4 rounded-lg border border-outline-variant bg-surface-container-low focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all duration-200 placeholder:text-outline text-sm" id="identifier" placeholder="contoh@email.com" type="text" />
                        </div>
                        <div class="space-y-1">
                            <div class="flex justify-between items-center px-1">
                                <label class="text-xs font-semibold text-on-surface-variant" for="password">
                                    Password
                                </label>
                                <a class="text-xs font-semibold text-primary hover:text-primary-container transition-colors" href="#">
                                    Lupa Password?
                                </a>
                            </div>
                            <div class="relative">
                                <input name="password" class="w-full h-11 px-4 rounded-lg border border-outline-variant bg-surface-container-low focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all duration-200 placeholder:text-outline text-sm" id="password" placeholder="Masukkan password Anda" type="password" />
                                <button class="absolute right-4 top-1/2 -translate-y-1/2 text-outline hover:text-primary transition-colors" type="button">
                                    <span class="material-symbols-outlined text-xl">visibility</span>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="w-full h-11 bg-primary text-on-primary font-semibold rounded-lg shadow-md shadow-primary/20 hover:bg-primary-container active:scale-[0.98] transition-all duration-200 flex items-center justify-center gap-2 mt-4 text-sm">
                            Log In
                        </button>
                    </form>

                    <div class="relative my-6">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-outline-variant"></div>
                        </div>
                        <div class="relative flex justify-center text-[10px]">
                            <span class="bg-surface-container-lowest px-3 text-outline font-medium uppercase tracking-widest">
                                Atau login dengan
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <button class="flex items-center justify-center gap-2 h-11 border border-outline-variant rounded-lg hover:bg-surface transition-colors active:scale-95 duration-150 group">
                            <svg class="w-4 h-4" viewbox="0 0 24 24">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"></path>
                                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"></path>
                                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"></path>
                                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"></path>
                            </svg>
                            <span class="text-xs font-semibold text-on-surface group-hover:text-primary transition-colors">Google</span>
                        </button>
                        <button class="flex items-center justify-center gap-2 h-11 border border-outline-variant rounded-lg hover:bg-surface transition-colors active:scale-95 duration-150 group">
                            <svg class="w-4 h-4 text-[#1877F2] fill-current" viewbox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"></path>
                            </svg>
                            <span class="text-xs font-semibold text-on-surface group-hover:text-[#1877F2] transition-colors">Facebook</span>
                        </button>
                    </div>

                    <div class="mt-6 text-center">
                        <p class="text-xs text-on-surface-variant font-medium">
                            Belum punya akun?
                            <a class="text-primary font-bold hover:underline transition-all ml-1" href="#">
                                Daftar Sekarang
                            </a>
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-surface-variant text-center">
                        <p class="text-[9px] text-outline uppercase tracking-widest mb-2">© 2024 VoyageEase. All rights reserved.</p>
                        <div class="flex gap-4 justify-center">
                            <a class="text-xs text-outline hover:text-primary transition-colors" href="#">Privacy Policy</a>
                            <a class="text-xs text-outline hover:text-primary transition-colors" href="#">Terms of Service</a>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <div class="fixed bottom-8 left-1/2 -translate-x-1/2 transform translate-y-20 opacity-0 transition-all duration-500 z-50" id="successToast">
        <div class="bg-surface-container-lowest shadow-2xl rounded-xl p-4 flex items-center gap-4 border border-primary/20 min-w-[320px]">
            <div class="w-10 h-10 bg-primary/10 text-primary rounded-full flex items-center justify-center">
                <span class="material-symbols-outlined">check_circle</span>
            </div>
            <div>
                <p class="font-semibold text-on-surface">Berhasil Masuk</p>
                <p class="text-sm text-on-surface-variant">Mengarahkan ke dashboard...</p>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function (e) {
            e.preventDefault(); // Mencegah reload instan agar toast terlihat
            const toast = document.getElementById('successToast');
            toast.classList.remove('translate-y-20', 'opacity-0');
            toast.classList.add('translate-y-0', 'opacity-100');

            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
                toast.classList.remove('translate-y-0', 'opacity-100');
            }, 3000);
            header('Location: /login'); // Redirect ke dashboard setelah toast muncul
        });

        document.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('mousedown', () => btn.classList.add('scale-95'));
            btn.addEventListener('mouseup', () => btn.classList.remove('scale-95'));
            btn.addEventListener('mouseleave', () => btn.classList.remove('scale-95'));
        });
    </script>
</body>

</html>