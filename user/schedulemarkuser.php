<?php
require_once __DIR__ . '/../includes/config.php';
header("Content-Type: application/json; charset=utf-8");
error_reporting(E_ALL);
ini_set('display_errors', 1);

function send_json($data, int $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function is_valid_date($s) {
    return preg_match('/^\d{4}-\d{2}-\d{2}$/', $s);
}

function map_row(array $r) {
    return [
        'idschedule' => (int)($r['idschedule'] ?? 0),
        'date' => $r['date'] ?? null,
        'location' => $r['location'] ?? null,
        'startTime' => $r['startTime'] ?? null,
        'endTime' => $r['endTime'] ?? null,
        'type' => $r['type'] ?? null,
        'team' => $r['team'] ?? null,
    ];
}

if (!isset($connection) || !$connection) {
    send_json(['ok'=>false,'msg'=>'Database connection not found'],500);
}

$method = $_SERVER['REQUEST_METHOD'];

// ================= GET =================
if($method==='GET'){
    $baseSelect = "SELECT idschedule, DATE_FORMAT(tanggal,'%Y-%m-%d') AS date, lokasi AS location, jam_mulai AS startTime, jam_selesai AS endTime, jenis_kegiatan AS type, tim AS team FROM schedulemark";
    
    if(!empty($_GET['date'])){
        $date = $_GET['date'];
        if(!is_valid_date($date)) send_json(['ok'=>false,'msg'=>'Format date harus YYYY-MM-DD'],422);
        $stmt = $connection->prepare($baseSelect." WHERE tanggal=? ORDER BY jam_mulai ASC");
        $stmt->bind_param('s',$date);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        send_json(array_map('map_row',$rows));
    }

    $nowMonth = date('Y-m');
    $stmt = $connection->prepare($baseSelect." WHERE DATE_FORMAT(tanggal,'%Y-%m')>=? ORDER BY tanggal ASC,jam_mulai ASC");
    $stmt->bind_param('s',$nowMonth);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    send_json(array_map('map_row',$rows));
}

// ================= POST =================
if($method==='POST'){
    $raw = file_get_contents('php://input');
    $data = json_decode($raw,true);
    if(!is_array($data)) $data=$_POST;

    $action = $data['action'] ?? $data['aksi'] ?? '';

    if($action==='update'){
        $id=(int)($data['id']??0);
        $team=trim($data['team']??'');
        if($id<=0) send_json(['ok'=>false,'msg'=>'ID tidak valid'],422);
        if($team==='') send_json(['ok'=>false,'msg'=>'Tim tidak boleh kosong'],422);
        $stmt=$connection->prepare("UPDATE schedulemark SET tim=? WHERE idschedule=?");
        $stmt->bind_param('si',$team,$id);
        $ok=$stmt->execute();
        send_json($ok?['ok'=>true,'msg'=>'Data berhasil diupdate']:['ok'=>false,'msg'=>'Gagal update: '.$stmt->error], $ok?200:500);
    }

    if($action==='confirm'){
        $id=(int)($data['idschedule']??0);
        if($id<=0) send_json(['ok'=>false,'msg'=>'ID tidak valid'],422);
        $stmt=$connection->prepare("SELECT idschedule, DATE_FORMAT(tanggal,'%Y-%m-%d') AS date, lokasi AS location, jam_mulai AS startTime, jam_selesai AS endTime, jenis_kegiatan AS type, tim AS team FROM schedulemark WHERE idschedule=? LIMIT 1");
        $stmt->bind_param('i',$id);
        $stmt->execute();
        $row=$stmt->get_result()->fetch_assoc();
        if(!$row) send_json(['ok'=>false,'msg'=>'Data tidak ditemukan'],404);
        send_json(['ok'=>true,'data'=>map_row($row)]);
    }

    send_json(['ok'=>false,'msg'=>'Action tidak dikenal'],400);
}

send_json(['ok'=>false,'msg'=>'Method not allowed'],405);
