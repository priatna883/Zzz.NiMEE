// Menunggu semua HTML dimuat sebelum menjalankan skrip
document.addEventListener('DOMContentLoaded', () => {

    // --- BAGIAN 1: KODE TOGGLE MATA (YANG DIPERBAIKI) ---
    const passwordInput = document.getElementById('password');
    // FIX 1: Menambahkan definisi variabel yang hilang
    const passwordToggle = document.getElementById('passwordToggle'); 

    if (passwordInput && passwordToggle) {
        passwordToggle.addEventListener('click', function() {
            // Mengubah tipe input
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // FIX 2: Menggunakan logika class toggle dari login.js
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    }

    // --- BAGIAN 2: KODE SUBMIT FORM ANDA (dari regis.js) ---
    const form = document.getElementById('loginForm');
    const usernameInput = document.getElementById('username');
    // 'passwordInput' sudah didefinisikan di atas
    const emailError = document.getElementById('emailError');
    const passwordError = document.getElementById('passwordError');
    const successMessage = document.getElementById('successMessage');

    // Pastikan form ada sebelum menambahkan listener
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // cegah reload

            let isValid = true;
            const username = usernameInput.value.trim();
            const password = passwordInput.value.trim(); // Menggunakan variabel dari Bagian 1

            // cek username
            if (!username) {
                if (emailError) { // Cek jika elemen ada
                    emailError.textContent = "Username atau email wajib diisi";
                    emailError.style.display = "block";
                }
                isValid = false;
            } else {
                if (emailError) emailError.style.display = "none";
            }

            // cek password
            if (!password) {
                if (passwordError) { // Cek jika elemen ada
                    passwordError.textContent = "Password wajib diisi";
                    passwordError.style.display = "block";
                }
                isValid = false;
            } else {
                if (passwordError) passwordError.style.display = "none";
            }

            if (!isValid) return; // stop kalau ada kosong

            // kirim ke PHP
            // NOTE: PHP Anda (regis.php) tidak mengirim balik "Akun berhasil dibuat",
            // tapi me-redirect ke login.php. Jadi logika fetch ini mungkin tidak
            // akan pernah masuk ke bagian 'if (data.includes...)'
            fetch('regis.php', { // Anda men-submit ke regis.php, bukan register.php
                method: 'POST',
                body: new FormData(form),
                credentials: 'same-origin'
            })
            .then(response => {
                // Jika PHP me-redirect, kita akan tahu dari sini
                if (response.redirected) {
                    window.location.href = response.url; // Ikuti redirect ke login.php
                    return;
                }
                return response.text();
            })
            .then(data => {
                if (!data) return; // Jika sudah redirect, 'data' akan kosong
                
                console.log("Response PHP:", data);

                // Ini mungkin tidak akan pernah berjalan karena PHP Anda
                // langsung me-redirect, BUKAN mengirim pesan "Akun berhasil dibuat"
                if (data.includes("Akun berhasil dibuat")) {
                    if (successMessage) successMessage.style.display = "block";
                    setTimeout(() => {
                        window.location.href = "login.php"; // Diubah dari login.html
                    }, 1500);
                } else {
                    // Jika PHP gagal (misal: username terpakai), pesan error akan 
                    // ada di 'data' (karena PHP tidak jadi redirect)
                    if (passwordError) {
                        passwordError.textContent = data;
                        passwordError.style.display = "block";
                    }
                }
            })
            .catch(err => {
                if (passwordError) {
                    passwordError.textContent = "Terjadi kesalahan server.";
                    passwordError.style.display = "block";
                }
                console.error("Error:", err);
            });
        });
    } // Akhir dari 'if (form)'
}); // Akhir dari DOMContentLoaded