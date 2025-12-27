<?php
// schedulemark.php (clean, final)
// Pastikan path ke config.php sesuai lokasi projectmu
require_once __DIR__ . '/../includes/config.php';

header("Content-Type: application/json; charset=utf-8");
error_reporting(E_ALL);
ini_set('display_errors', 1);


// --- Helpers ---
function send_json($data, int $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function is_valid_date($s) {
    return (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $s);
}
function is_valid_month($s) {
    return (bool) preg_match('/^\d{4}-\d{2}$/', $s);
}
function is_valid_time($s) {
    return (bool) preg_match('/^\d{2}:\d{2}$/', $s);
}
function map_row(array $r) {
    return [
        'idschedule' => isset($r['idschedule']) ? (int)$r['idschedule'] : null,
        'date'       => $r['date'] ?? null,
        'location'   => $r['location'] ?? null,
        'startTime'  => $r['startTime'] ?? null,
        'endTime'    => $r['endTime'] ?? null,
        'type'       => $r['type'] ?? null,
        'team'       => $r['team'] ?? null,
    ];
}

// Pastikan $connection ada dari config.php
if (!isset($connection) || !$connection) {
    send_json(['ok' => false, 'msg' => 'Database connection not found'], 500);
}

$method = $_SERVER['REQUEST_METHOD'];

// ================= GET (READ) =================
if ($method === 'GET') {
    $formatFc = isset($_GET['format']) && strtolower($_GET['format']) === 'fc';

    $baseSelect = "
        SELECT
            idschedule,
            DATE_FORMAT(tanggal, '%Y-%m-%d') AS date,
            lokasi AS location,
            jam_mulai AS startTime,
            jam_selesai AS endTime,
            jenis_kegiatan AS type,
            tim AS team
        FROM schedulemark
    ";

    // GET by month => ?month=YYYY-MM
    if (!empty($_GET['month'])) {
        $month = $_GET['month'];
        if (!is_valid_month($month)) send_json(['ok' => false, 'msg' => 'Format month harus YYYY-MM'], 422);

        $sql = $baseSelect . " WHERE DATE_FORMAT(tanggal, '%Y-%m') = ? ORDER BY tanggal ASC, jam_mulai ASC";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param('s', $month);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = $res->fetch_all(MYSQLI_ASSOC);
        $out = array_map('map_row', $rows);
        send_json($out);
    }

    // GET by date => ?date=YYYY-MM-DD
    if (!empty($_GET['date'])) {
        $date = $_GET['date'];
        if (!is_valid_date($date)) send_json(['ok' => false, 'msg' => 'Format date harus YYYY-MM-DD'], 422);

        $sql = $baseSelect . " WHERE tanggal = ? ORDER BY jam_mulai ASC";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param('s', $date);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = $res->fetch_all(MYSQLI_ASSOC);
        $out = array_map('map_row', $rows);
        send_json($out);
    }

    // Default: bulan sekarang ke depan
    $nowMonth = date('Y-m');
    $sql = $baseSelect . " WHERE DATE_FORMAT(tanggal, '%Y-%m') >= ? ORDER BY tanggal ASC, jam_mulai ASC";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param('s', $nowMonth);
    $stmt->execute();
    $res = $stmt->get_result();
    $rows = $res->fetch_all(MYSQLI_ASSOC);
    $out = array_map('map_row', $rows);
    send_json($out);
}

// ================= POST (CREATE / UPDATE / DELETE) =================
if ($method === 'POST') {
    // baca JSON body atau fallback ke $_POST
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (!is_array($data)) $data = $_POST;

    $action = $data['action'] ?? $data['aksi'] ?? '';

    // -------- CREATE ----------
    if ($action === 'create') {
        $date      = trim($data['date'] ?? '');
        $location  = trim($data['location'] ?? '');
        $startTime = trim($data['startTime'] ?? '');
        $endTime   = trim($data['endTime'] ?? '');
        $type      = trim($data['type'] ?? '');
        $team      = trim($data['team'] ?? '');

        $errs = [];
        if (!$date || !is_valid_date($date)) $errs[] = 'Tanggal wajib & valid (YYYY-MM-DD).';
        if ($startTime && !is_valid_time($startTime)) $errs[] = 'Format jam_mulai harus HH:MM.';
        if ($endTime && !is_valid_time($endTime)) $errs[] = 'Format jam_selesai harus HH:MM.';
        if ($type === '') $errs[] = 'Jenis kegiatan (type) wajib.';
        if ($location === '') $errs[] = 'Lokasi (location) wajib.';
        if ($errs) send_json(['ok' => false, 'msg' => implode(' ', $errs)], 422);

        $sql = "INSERT INTO schedulemark (tanggal, lokasi, jam_mulai, jam_selesai, jenis_kegiatan, tim)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $connection->prepare($sql);
        if (!$stmt) send_json(['ok' => false, 'msg' => 'Prepare failed: '.$connection->error], 500);
        // jika jam kosong gunakan NULL (bind as string still OK; MySQL will store empty string unless you send null)
        $stmt->bind_param('ssssss', $date, $location, $startTime, $endTime, $type, $team);
        $ok = $stmt->execute();
        if (!$ok) send_json(['ok' => false, 'msg' => 'Gagal menyimpan: '.$stmt->error], 500);
        $newId = $stmt->insert_id;
        send_json(['ok' => true, 'msg' => 'Berhasil ditambah', 'idschedule' => $newId], 201);
    }

    // -------- UPDATE ----------
    if ($action === 'update') {
        $id = (int)($data['id'] ?? $data['idschedule'] ?? 0);
        if ($id <= 0) send_json(['ok' => false, 'msg' => 'ID tidak valid'], 422);

        $date      = trim($data['date'] ?? '');
        $location  = trim($data['location'] ?? '');
        $startTime = trim($data['startTime'] ?? '');
        $endTime   = trim($data['endTime'] ?? '');
        $type      = trim($data['type'] ?? '');
        $team      = trim($data['team'] ?? '');

        // (opsional) validasi
        if ($date && !is_valid_date($date)) send_json(['ok' => false, 'msg' => 'Format tanggal salah'], 422);
        if ($startTime && !is_valid_time($startTime)) send_json(['ok' => false, 'msg' => 'Format jam_mulai salah'], 422);

        $sql = "UPDATE schedulemark
                SET tanggal = ?, lokasi = ?, jam_mulai = ?, jam_selesai = ?, jenis_kegiatan = ?, tim = ?
                WHERE idschedule = ?";
        $stmt = $connection->prepare($sql);
        if (!$stmt) send_json(['ok' => false, 'msg' => 'Prepare failed: '.$connection->error], 500);
        $stmt->bind_param('ssssssi', $date, $location, $startTime, $endTime, $type, $team, $id);
        $ok = $stmt->execute();
        if ($ok) {
            send_json(['ok' => true, 'msg' => 'Data berhasil diupdate']);
        } else {
            send_json(['ok' => false, 'msg' => 'Gagal update: '.$stmt->error], 500);
        }
    }

    // -------- DELETE ----------
    if ($action === 'delete') {
        $id = (int)($data['id'] ?? $data['idschedule'] ?? 0);
        if ($id <= 0) send_json(['ok' => false, 'msg' => 'ID tidak valid'], 422);

        $stmt = $connection->prepare("DELETE FROM schedulemark WHERE idschedule = ?");
        if (!$stmt) send_json(['ok' => false, 'msg' => 'Prepare failed: '.$connection->error], 500);
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        if ($ok) {
            send_json(['ok' => true, 'msg' => 'Data berhasil dihapus']);
        } else {
            send_json(['ok' => false, 'msg' => 'Gagal hapus: '.$stmt->error], 500);
        }
    }

    send_json(['ok' => false, 'msg' => 'Action tidak dikenal'], 400);
}

// fallback
send_json(['ok' => false, 'msg' => 'Method not allowed'], 405);
