document.addEventListener('DOMContentLoaded', () => {
    // 1. Logika Tampilkan/Sembunyikan Password (Fixing the ReferenceError)
    const passwordInput = document.getElementById('password');
    // Anda mungkin perlu menambahkan elemen <i> dengan id="passwordToggle" di login.php
    const passwordToggle = document.getElementById('passwordToggle'); 

    if (passwordInput && passwordToggle) {
        passwordToggle.addEventListener('click', function() {
            // Mengubah tipe input dari 'password' ke 'text' atau sebaliknya
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Mengubah ikon (membutuhkan library ikon seperti Font Awesome)
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    }

    // 2. Logika Form Submission (Kode Anda Sebelumnya)
    document.getElementById("loginForm").onsubmit = async (e) => {
        e.preventDefault();

        // Reset error
        document.querySelectorAll(".error").forEach(el => el.textContent = "");
        document.getElementById("loginError").textContent = "";

        const btn = document.getElementById("loginButton");
        const spinner = btn.querySelector(".loading-spinner");
        const text = btn.querySelector(".btn-text");

        btn.disabled = true;
        spinner.style.display = "inline-block";
        text.textContent = "Loading...";

        const formData = new FormData(e.target);

        try {
            const res = await fetch("", { method: "POST", body: formData });
            const data = await res.json();

            if (data.success) {
                // Sukses!
                window.location.href = "Anime/anime.php";
            } else {
                document.getElementById("loginError").textContent = data.msg;
            }
        } catch (err) {
            document.getElementById("loginError").textContent = "Koneksi gagal! Cek internet.";
        }

        // Reset tombol
        btn.disabled = false;
        spinner.style.display = "none";
        text.textContent = "Masuk";
    };
});