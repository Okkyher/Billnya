document.addEventListener("DOMContentLoaded", () => {
  const registerForm = document.getElementById("registerForm");
  const loginForm = document.getElementById("loginForm");

  // === Handle Form Login ===
  loginForm.addEventListener("submit", (e) => {
    e.preventDefault();
    const email = document.getElementById("loginEmail").value.trim();
    const password = document.getElementById("loginPassword").value.trim();

    if (email === "" || password === "") {
      showModal("Harap isi semua kolom login.");
      return;
    }

    // Simulasi login sukses
    showModal("Login berhasil! Anda akan diarahkan ke halaman checkout...");
    setTimeout(() => {
      window.location.href = "checkout.html"; // ✅ arahkan ke halaman checkout
    }, 1500);
  });

  // === Handle Form Register ===
  registerForm.addEventListener("submit", (e) => {
    e.preventDefault();

    const name = document.getElementById("regName").value.trim();
    const email = document.getElementById("regEmail").value.trim();
    const password = document.getElementById("regPassword").value.trim();
    const confirm = document.getElementById("regConfirmPassword").value.trim();
    const agree = document.getElementById("agreeTerms").checked;

    if (!name || !email || !password || !confirm) {
      showModal("Harap isi semua kolom pendaftaran.");
      return;
    }

    if (password !== confirm) {
      showModal("Password tidak cocok. Periksa kembali.");
      return;
    }

    if (!agree) {
      showModal("Anda harus menyetujui syarat & ketentuan.");
      return;
    }

    // Simulasi pendaftaran sukses
    showModal("Pendaftaran berhasil! Mengarahkan ke halaman checkout...");
    setTimeout(() => {
      window.location.href = "checkout.html"; // ✅ arahkan ke checkout.html
    }, 1500);
  });

  // === Fungsi Modal Notifikasi ===
  function showModal(message) {
    document.getElementById("messageModalBody").innerText = message;
    const modal = new bootstrap.Modal(document.getElementById("messageModal"));
    modal.show();
  }
});


// Ambil parameter redirect dari URL (misalnya ?redirect=checkout)
const params = new URLSearchParams(window.location.search);
const redirectPage = params.get('redirect') || 'checkout';

// Tangani login
const loginForm = document.getElementById("loginForm");
if (loginForm) {
  loginForm.addEventListener("submit", function (e) {
    e.preventDefault();

    // Simulasi login sukses (nanti bisa ganti validasi sesuai database)
    setTimeout(() => {
      window.location.href = `${redirectPage}.html`;
    }, 1000);
  });
}

// Tangani register
const registerForm = document.getElementById("registerForm");
if (registerForm) {
  registerForm.addEventListener("submit", function (e) {
    e.preventDefault();

    // Simulasi register sukses
    setTimeout(() => {
      window.location.href = `${redirectPage}.html`;
    }, 1000);
  });
}
