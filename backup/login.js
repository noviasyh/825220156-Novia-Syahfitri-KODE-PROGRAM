/*************************************************************
 * AUTH + AUTOSAVE (Token login, auto-expired, & simpan draft)
 *************************************************************/

/* ====== KONSTAN ====== */
const AUTH_TOKEN_KEY = "token";
const AUTH_EXP_KEY = "expires_at";
const RETURN_URL_KEY = "return_url";
const DRAFT_PREFIX = "draft:"; // kunci draft per-halaman
const LOGIN_URL = "login.html"; // ganti sesuai route login kamu
const DASHBOARD_URL = "dashboard.html"; // opsional

/* ====== UTIL WAKTU ====== */
const nowMs = () => Date.now();
const parseMs = (x) => new Date(x).getTime();

/* ====== AUTH STORAGE ====== */
function saveAuth(token, expires_at) {
  localStorage.setItem(AUTH_TOKEN_KEY, token);
  localStorage.setItem(AUTH_EXP_KEY, expires_at);
}

function clearAuth() {
  localStorage.removeItem(AUTH_TOKEN_KEY);
  localStorage.removeItem(AUTH_EXP_KEY);
}

function getToken() {
  return localStorage.getItem(AUTH_TOKEN_KEY);
}

function getExpireMs() {
  const exp = localStorage.getItem(AUTH_EXP_KEY);
  return exp ? parseMs(exp) : 0;
}

function isTokenValid() {
  const t = getToken();
  const exp = getExpireMs();
  return !!t && exp > nowMs();
}

/* ====== LOGIKA LOGIN ====== */
async function handleLogin(email, password) {
  const res = await fetch("login.php", {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: `email=${encodeURIComponent(email)}&password=${encodeURIComponent(
      password
    )}`,
  });

  const data = await res.json();

  if (data.success) {
    // Jika login sukses, simpan token atau informasi lainnya
    saveAuth(data.token, data.expires_at);

    // Redirect berdasarkan role
    if (data.role === "Admin") {
      location.href = "indexadmin.php"; // Halaman Admin
    } else if (data.role === "Staff") {
      location.href = "indexuser.php"; // Halaman User
    } else {
      showMessage("Role tidak dikenal", "red");
    }

    return { ok: true };
  } else {
    return { ok: false, message: data.message || "Invalid email or password." };
  }
}

/* ====== HOOK FORM LOGIN KAMU (opsional jika mau auto wiring) ====== */
document.addEventListener("DOMContentLoaded", () => {
  const loginForm = document.querySelector("#login-form form");
  if (!loginForm) return;

  const emailInput = loginForm.querySelector('input[name="email"]');
  const passInput = loginForm.querySelector('input[name="password"]');

  loginForm.addEventListener("submit", async (e) => {
    e.preventDefault();
    const email = (emailInput?.value || "").trim();
    const pass = (passInput?.value || "").trim();

    if (!email || !pass) {
      showMessage("Please fill all fields.", "red");
      return;
    }

    try {
      const result = await handleLogin(email, pass);
      if (!result.ok) showMessage(result.message, "red");
      else showMessage("Login Successful!", "green");
    } catch (err) {
      console.error(err);
      showMessage("Error connecting to server.", "red");
    }
  });
});

/* ====== UTIL PESAN ====== */
function showMessage(text, color) {
  let msg = document.querySelector(".message");
  if (!msg) {
    msg = document.createElement("div");
    msg.classList.add("message");
    msg.style.textAlign = "center";
    msg.style.fontSize = "14px";
    msg.style.marginTop = "10px";
    document.querySelector(".form-box.active")?.appendChild(msg) ||
      document.querySelector("form")?.appendChild(msg);
  }
  msg.textContent = text;
  msg.style.color = color;
}
