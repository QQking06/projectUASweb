<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Sekolah Musik</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icon lucide -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            background: #ffffff;
            font-family: 'Inter', sans-serif;
        }

        .login-box {
            max-width: 460px !important;
        }

        .login-icon-box {
            width: 64px;
            height: 64px;
            background: #4B6BFB;
            border-radius: 20px;
        }

        .login-label {
            font-weight: 500;
            font-size: 15px;
        }

        .form-control {
            border-radius: 12px !important;
            background: #f3f3f5 !important;
            border: 1px solid #dcdce0 !important;
            padding: 10px 16px;
            height: 48px;
            font-size: 15px;
            font-weight: 400;
            width: 100% !important;
        }

        .btn-login {
            background: #4B6BFB;
            color: white;
            border-radius: 12px;
            height: 48px;
            width: 100% !important;
            font-weight: 500;
        }

        .btn-login:hover {
            background: #3A5AEB;
            color: white;
        }

        /* -------------------------
           CUSTOM DROPDOWN (Figma)
        -------------------------- */
        .custom-dropdown {
            position: relative;
            width: 100%;
        }

        .dropdown-trigger {
            background: #f3f3f5;
            border: 1px solid #dcdce0;
            border-radius: 12px;
            padding: 10px 16px;
            height: 48px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 15px;
            font-weight: 500;
            color: #555;
        }

        .dropdown-trigger:hover {
            background: #ececf0;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            width: 100%;
            top: 52px;
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #eee;
            padding: 6px 0;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            z-index: 20;
        }

        .dropdown-item {
            padding: 10px 16px;
            font-size: 15px;
            cursor: pointer;
            color: #333;
        }

        .dropdown-item:hover {
            background: #e8eaf2;
        }
    </style>

</head>

<body>

<div class="container min-vh-100 d-flex justify-content-center align-items-center">
    <div class="login-box w-100 p-4">

        <!-- Header -->
        <div class="text-center mb-4">
            <div class="d-flex justify-content-center mb-3">
                <div class="login-icon-box d-flex align-items-center justify-content-center">
                    <i data-lucide="music" class="text-white" style="width:32px; height:32px;"></i>
                </div>
            </div>

            <h4 class="mb-1" style="color:#1E1E1E; font-weight:500;">
                Sistem Informasi Sekolah Musik
            </h4>
            <p class="text-muted">Selamat datang kembali</p>
        </div>

        <!-- FORM LOGIN -->
        <form method="POST" action="{{ route('login.process') }}">
            @csrf

            <!-- Email -->
            <div class="mb-3">
                <label class="login-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="nama@example.com" required>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label class="login-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <!-- Custom Dropdown Pilih Peran -->
            <div class="mb-3">
                <label class="login-label">Pilih Peran</label>

                <div class="custom-dropdown" id="roleDropdown">
                    <div class="dropdown-trigger">
                        <span id="selectedRole">Pilih peran Anda</span>
                        <i data-lucide="chevron-down"></i>
                    </div>

                    <div class="dropdown-menu">
                        <div class="dropdown-item" data-value="admin">Admin</div>
                        <div class="dropdown-item" data-value="instruktur">Instruktur</div>
                        <div class="dropdown-item" data-value="siswa">Siswa</div>
                        <div class="dropdown-item" data-value="manajer">Manajer</div>
                    </div>

                    <input type="hidden" name="role" id="roleInput" required>
                </div>
            </div>

            <!-- Tombol -->
            <button type="submit" class="btn btn-login">
                Masuk
            </button>

            <div class="text-center mt-3">
                <a href="#" style="color:#4B6BFB; text-decoration:none;">Lupa Password?</a>
            </div>
        </form>

        <!-- Footer -->
        <div class="text-center mt-4 text-muted">
            © 2025 Sekolah Musik Harmony
        </div>

    </div>
</div>

<!-- Custom Dropdown JS -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const dropdown = document.getElementById("roleDropdown");
        const trigger = dropdown.querySelector(".dropdown-trigger");
        const menu = dropdown.querySelector(".dropdown-menu");
        const hiddenInput = document.getElementById("roleInput");
        const selectedText = document.getElementById("selectedRole");

        trigger.addEventListener("click", () => {
            menu.style.display = menu.style.display === "block" ? "none" : "block";
        });

        dropdown.querySelectorAll(".dropdown-item").forEach(item => {
            item.addEventListener("click", () => {
                const value = item.getAttribute("data-value");
                selectedText.textContent = item.textContent;
                hiddenInput.value = value;
                menu.style.display = "none";
            });
        });

        document.addEventListener("click", function (e) {
            if (!dropdown.contains(e.target)) {
                menu.style.display = "none";
            }
        });
    });
</script>

<script>
    lucide.createIcons();
</script>

</body>
</html>
