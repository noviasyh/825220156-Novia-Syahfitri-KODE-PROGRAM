<?php
// stokbaranguser.php
require_once __DIR__ . '/../includes/config.php';

// helper
function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function img_path($s){
    if(!$s) return '../assets/img/placeholder.svg';
    $s = str_replace('\\','/',$s);
    if (strpos($s, 'admin/uploads/') === 0) return '../' . $s;
    if (strpos($s, 'uploads/') === 0)      return '../admin/' . $s;
    return '../admin/uploads/' . $s;
}

// Ambil data barang dari DB
$dataBarang = [];
$q = mysqli_query($connection, "SELECT * FROM stokbarang ORDER BY tanggalUpdate DESC");
if($q && mysqli_num_rows($q)>0){
    while($row = mysqli_fetch_assoc($q)){
        $dataBarang[] = [
            "id"    => $row["idBarang"] ?? $row["idStok"],
            "nama"  => $row["namaBarang"],
            "desc"  => $row["deskripsiBarang"],
            "img"   => img_path($row["gambarBarang"]),
            "stokAwal" => (int)$row["stok"]
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Stok Barang - User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <style>
    body{font-family:'Poppins',sans-serif;background:#f6f7fb}
    header.app-header{background:#d8e0ea;padding:12px 0;margin-bottom:18px}
    .brand{font-weight:700;font-size:20px;color:#194868}
    .item-card{background:#fff;border-radius:12px;padding:12px;text-align:center;box-shadow:0 6px 18px rgba(0,0,0,0.06)}
    .item-card img{width:92px;height:92px;object-fit:cover;border-radius:8px;margin-bottom:8px}
    .counter{display:flex;align-items:center;justify-content:center;gap:12px;margin-top:8px}
    .qty-pill{min-width:40px;background:#f1f5f9;border-radius:8px;padding:6px 8px}
    .info-btn{position:absolute;right:10px;top:10px;border:0;background:#eef2ff;border-radius:6px;padding:4px 8px}
  </style>
</head>
<body>
<header class="app-header">
  <div class="container d-flex align-items-center justify-content-between">
    <div class="brand">LOGO</div>
    <nav class="d-none d-md-flex gap-3">
      <a class="nav-link" href="../admin/statuskegiatan.php">Status Kegiatan</a>
      <a class="nav-link" href="../admin/datasiswa.php">Data Siswa</a>
      <a class="nav-link" href="schedulemarkuser.html">Kegiatan Marketing</a>
      <a class="nav-link fw-semibold" href="stokbaranguser.php">Stok Barang</a>
    </nav>
    <button class="btn btn-login" onclick="location.href='indexuser.php'">Login</button>
  </div>
</header>

<main class="container">
  <div id="barangList" class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4"></div>

  <div class="mt-4 text-end">
    <button id="btnNext" class="btn btn-primary" disabled>Next</button>
  </div>
</main>

<script>
/* ========== Data from PHP ========== */
const serverData = <?= json_encode($dataBarang, JSON_UNESCAPED_UNICODE) ?>;

/* ========== Mode (edit or normal) ========== */
const url = new URL(window.location.href);
const mode = url.searchParams.get('mode'); // "edit" or null

/* ========== LocalStorage KEY ========== */
const KEY = 'barangDipilih'; // canonical key

/* ========== Read previous selections (if any) ========== */
/* Structure of barangDipilih: [ { id, nama, dipakai, stokAwal } ] */
let prev = JSON.parse(localStorage.getItem(KEY) || '[]');

/* ========== Build state: each item gets dipakai from prev when available ========== */
let state = serverData.map(item => {
  const found = prev.find(p => Number(p.id) === Number(item.id));
  return {
    id: item.id,
    nama: item.nama,
    desc: item.desc,
    img: item.img,
    stokAwal: item.stokAwal,
    dipakai: found ? Number(found.dipakai) : 0 // start from 0, or previously chosen amount
  };
});

/* ========== DOM refs ========== */
const listEl = document.getElementById('barangList');
const btnNext = document.getElementById('btnNext');

/* ========== Render ========= */
function render(){
  listEl.innerHTML = '';
  if(!state.length){
    listEl.innerHTML = '<div class="text-center text-muted">Belum ada barang.</div>';
    return;
  }

  state.forEach((it, idx) => {
    const col = document.createElement('div');
    col.className = 'col';

    col.innerHTML = `
      <div class="item-card position-relative" data-idx="${idx}">
        <button class="info-btn" type="button">i</button>
        <img src="${it.img}" alt="${escapeHtml(it.nama)}" onerror="this.src='../assets/img/placeholder.svg'">
        <h6 class="mt-2 mb-1">${escapeHtml(it.nama)}</h6>
        <div class="small text-muted mb-2">${escapeHtml(it.desc || '-')}</div>
        <div class="counter">
          <button class="btn btn-sm btn-outline-secondary" data-action="dec" data-idx="${idx}">-</button>
          <div class="qty-pill"><strong class="qty">${it.dipakai}</strong></div>
          <button class="btn btn-sm btn-outline-primary" data-action="inc" data-idx="${idx}">+</button>
        </div>
        <div class="small text-muted mt-2">Stok tersedia: ${it.stokAwal}</div>
      </div>
    `;
    listEl.appendChild(col);
  });

  updateNext();
}

/* helper untuk XSS-safe text in JS template */
function escapeHtml(s){
  return String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

/* ========== Update Next button state ========= */
function updateNext(){
  const any = state.some(it => Number(it.dipakai) > 0);
  btnNext.disabled = !any;
}

/* ========== Event delegation for +/- buttons ========== */
listEl.addEventListener('click', (e) => {
  const btn = e.target.closest('button[data-action]');
  if(!btn) return;
  const idx = Number(btn.dataset.idx);
  const action = btn.dataset.action;
  const item = state[idx];
  if(!item) return;

  if(action === 'inc'){
    // increment: we cap at stokAwal
    if(item.dipakai < item.stokAwal) item.dipakai = Number(item.dipakai) + 1;
  } else if(action === 'dec'){
    if(item.dipakai > 0) item.dipakai = Number(item.dipakai) - 1;
  }

  // update DOM for that card
  const card = listEl.querySelector(`.item-card[data-idx="${idx}"]`);
  if(card){
    card.querySelector('.qty').textContent = item.dipakai;
  }

  updateNext();
});

/* ========== Next button: save to localStorage and redirect ========== */
btnNext.addEventListener('click', () => {
  // build array of selections (only those dipakai > 0)
  const selections = state
    .filter(it => Number(it.dipakai) > 0)
    .map(it => ({
      id: it.id,
      nama: it.nama,
      dipakai: Number(it.dipakai),
      stokAwal: Number(it.stokAwal)
    }));

  // save canonical key
  localStorage.setItem(KEY, JSON.stringify(selections));

  // redirect: if editing, go back to pagekonfirm; otherwise to schedule
  if(mode === 'edit'){
    window.location.href = 'pagekonfirm.html';
  } else {
    window.location.href = 'schedulemarkuser.html';
  }
});

/* initial render */
render();
</script>
</body>
</html>
