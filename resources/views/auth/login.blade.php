<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Log In - VoyageEase</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    
    <style>
        :root {
            --bs-body-font-family: 'Inter', sans-serif;
            --custom-primary: #436600;
            --custom-primary-hover: #568102;
            --custom-primary-light: #a5d659;
            --custom-surface: #f9f9f9;
        }

        body {
            background-color: var(--custom-surface);
            color: #1a1c1c;
        }

        /* Override Bootstrap Primary Colors with Custom Olive Theme */
        .text-primary-custom { color: var(--custom-primary) !important; }
        .bg-primary-custom { background-color: var(--custom-primary) !important; }
        
        .btn-primary-custom {
            background-color: var(--custom-primary);
            border-color: var(--custom-primary);
            color: #ffffff;
            font-weight: 600;
            padding: 0.65rem 1rem;
            border-radius: 0.5rem;
            box-shadow: 0 4px 12px rgba(67, 102, 0, 0.2);
            transition: all 0.2s ease;
        }
        .btn-primary-custom:hover, .btn-primary-custom:focus {
            background-color: var(--custom-primary-hover);
            border-color: var(--custom-primary-hover);
            color: #ffffff;
            transform: translateY(-1px);
        }
        .btn-primary-custom:active {
            transform: scale(0.98);
        }

        /* Form Customizations */
        .form-control-custom {
            background-color: #f3f3f4;
            border: 1px solid #c1c6d5;
            border-radius: 0.5rem;
            padding: 0.65rem 1rem;
            font-size: 0.875rem;
        }
        .form-control-custom:focus {
            background-color: #fff;
            border-color: var(--custom-primary);
            box-shadow: 0 0 0 0.25rem rgba(67, 102, 0, 0.15);
        }

        /* Left Banner Background */
        .banner-bg {
            background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCwnVMRvtDhW_FfXVXXNlJSOOFRTmHGZnvFjbvhxcgh3e6w9m_nyW49az_rDTd25BXwoYGtGWBYt6ZNYxrjU3AY2-Xw9WM5xkqT_NtcGWjJXqKwlqSn1WEBhHBbhzjmGe_v9kvJq4dgbbmXrLtQlc-0VhdFswzjTgxL6jRF_DlCHbsejhfbo7q1VJJ-PtcErfl32V3mpI7riaDzkByMGAsdX-d0iUZrR9XM1-BhoKleNuYLSSvPEiGk');
            background-size: cover;
            background-position: center;
            position: relative;
        }
        .banner-overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(to top right, rgba(67, 102, 0, 0.85), rgba(26, 28, 28, 0.6));
            z-index: 1;
        }
        .banner-content {
            position: relative;
            z-index: 2;
        }

        /* Glass / Badge Effect */
        .badge-glass {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(8px);
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #fff;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            vertical-align: middle;
        }

        .divider-text {
            position: relative;
            text-align: center;
            margin: 1.5rem 0;
        }
        .divider-text::before {
            content: "";
            position: absolute;
            top: 50%; left: 0; right: 0;
            border-top: 1px solid #e2e2e2;
            z-index: 1;
        }
        .divider-text span {
            background-color: #ffffff;
            padding: 0 0.75rem;
            position: relative;
            z-index: 2;
            color: #717785;
            font-size: 0.65rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }
        
        .btn-outline-custom {
            border: 1px solid #c1c6d5;
            background: transparent;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.6rem;
            border-radius: 0.5rem;
            color: #1a1c1c;
            transition: all 0.15s;
        }
        .btn-outline-custom:hover {
            background-color: #f9f9f9;
            border-color: #717785;
        }
    </style>
</head>

<body>
    <main class="container-fluid min-vh-100 d-flex align-items-center justify-content-center p-3 p-md-4">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden w-100 bg-white" style="max-width: 1100px; min-height: 600px;">
            <div class="row g-0 h-100">
                
                <div class="col-md-6 d-none d-md-flex flex-column justify-content-between p-4 p-lg-5 banner-bg text-white">
                    <div class="banner-overlay"></div>
                    
                    <div class="banner-content">
                        <div class="d-flex align-items-center gap-2 mb-4">
                            <span class="material-symbols-outlined fs-2">flight_takeoff</span>
                            <span class="fs-4 fw-bold tracking-tight">VoyageEase</span>
                        </div>
                        <h1 class="display-6 fw-bold mb-3">Jelajahi Dunia Bersama Kami</h1>
                        <p class="text-white-50 fw-light mb-0" style="font-size: 0.95rem; line-height: 1.6;">
                            Temukan destinasi impian Anda dengan penawaran eksklusif dan kemudahan pemesanan dalam satu genggaman.
                        </p>
                    </div>

                    <div class="banner-content d-flex flex-column gap-2 align-items-start mt-5">
                        <div class="badge-glass">
                            <span class="material-symbols-outlined fs-6">verified</span>
                            <span>Mitra Terpercaya</span>
                        </div>
                        <div class="badge-glass">
                            <span class="material-symbols-outlined fs-6">support_agent</span>
                            <span>Layanan 24/7</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 p-4 p-lg-5 d-flex flex-column justify-content-center">
                    <div class="w-100 mx-auto" style="max-width: 380px;">
                        
                        <div class="d-flex d-md-none align-items-center gap-2 mb-4 text-primary-custom">
                            <span class="material-symbols-outlined fs-3">flight_takeoff</span>
                            <span class="fs-5 fw-bold">VoyageEase</span>
                        </div>

                        <div class="mb-4">
                            <h2 class="fs-3 fw-bold mb-1 text-dark">Log In ke Akun Anda</h2>
                            <p class="text-secondary small mb-0">
                                Nikmati kemudahan reservasi hotel, tiket pesawat, dan lainnya
                            </p>
                        </div>

                        <form action="/login" method="POST" id="loginForm">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary mb-1" for="identifier">
                                    Email atau Nomor Handphone
                                </label>
                                <input name="email" type="text" class="form-control form-control-custom" id="identifier" placeholder="contoh@email.com" required />
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label small fw-semibold text-secondary mb-0" for="password">
                                        Password
                                    </label>
                                    <a href="#" class="small fw-semibold text-primary-custom text-decoration-none">
                                        Lupa Password?
                                    </a>
                                </div>
                                <div class="position-relative">
                                    <input name="password" type="password" class="form-control form-control-custom pe-5" id="password" placeholder="Masukkan password Anda" required />
                                    <button class="btn border-0 position-absolute end-0 top-50 translate-middle-y text-secondary pe-3" type="button" id="togglePassword">
                                        <span class="material-symbols-outlined fs-5" id="eyeIcon">visibility</span>
                                    </button>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary-custom w-100 mt-2 d-flex align-items-center justify-content-center gap-2">
                                <span>Log In</span>
                            </button>
                        </form>

                        <div class="divider-text">
                            <span>Atau login dengan</span>
                        </div>

                        <div class="row g-2 mb-4">
                            <div class="col-6">
                                <button class="btn btn-outline-custom w-100 d-flex align-items-center justify-content-center gap-2">
                                    <svg class="w-4 h-4" width="16" height="16" viewbox="0 0 24 24">
                                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"></path>
                                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"></path>
                                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"></path>
                                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"></path>
                                    </svg>
                                    <span>Google</span>
                                </button>
                            </div>
                            <div class="col-6">
                                <button class="btn btn-outline-custom w-100 d-flex align-items-center justify-content-center gap-2">
                                    <svg width="16" height="16" viewbox="0 0 24 24" fill="#1877F2">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"></path>
                                    </svg>
                                    <span>Facebook</span>
                                </button>
                            </div>
                        </div>

                        <div class="text-center mb-4">
                            <p class="small text-secondary mb-0">
                                Belum punya akun?
                                <a href="#" class="text-primary-custom fw-bold text-decoration-none ms-1">
                                    Daftar Sekarang
                                </a>
                            </p>
                        </div>

                        <div class="pt-3 border-top text-center">
                            <p class="text-muted mb-1" style="font-size: 0.65rem; letter-spacing: 0.08em;">© 2024 VOYAGEEASE. ALL RIGHTS RESERVED.</p>
                            <div class="d-flex gap-3 justify-content-center">
                                <a href="#" class="text-secondary text-decoration-none" style="font-size: 0.75rem;">Privacy Policy</a>
                                <a href="#" class="text-secondary text-decoration-none" style="font-size: 0.75rem;">Terms of Service</a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </main>

    <div class="toast-container position-fixed bottom-0 start-50 translate-middle-x p-3" style="z-index: 1100;">
        <div id="successToast" class="toast align-items-center bg-white border-0 shadow-lg rounded-3" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex p-2">
                <div class="toast-body d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle p-2">
                        <span class="material-symbols-outlined">check_circle</span>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold text-dark">Berhasil Masuk</h6>
                        <small class="text-secondary">Mengarahkan ke dashboard...</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Fitur Toggle Show/Hide Password
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.textContent = 'visibility_off';
            } else {
                passwordInput.type = 'password';
                eyeIcon.textContent = 'visibility';
            }
        });

        // Fitur Submit Form & Bootstrap Toast
        document.getElementById('loginForm').addEventListener('submit', function (e) {
            e.preventDefault(); // Mencegah reload agar toast bisa terlihat
            
            // Trigger Bootstrap Toast
            const toastEl = document.getElementById('successToast');
            const toast = new bootstrap.Toast(toastEl, { delay: 2000 });
            toast.show();

            // Simulasi redirect setelah 2 detik
            setTimeout(() => {
                this.submit(); 
            }, 1000);
        });
    </script>
</body>
</html>