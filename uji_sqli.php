<?php

require_once 'Database.php';

$db = (new Database())->getConnection();

// Simulasi input berbahaya dari penyerang
$inputPenyerang = "' OR '1'='1";

echo "=== 1. VERSI RENTAN (Gabung String Langsung) ===\n";
$queryRentan = "SELECT * FROM buku WHERE judul = '{$inputPenyerang}'";
echo "Query dieksekusi: {$queryRentan}\n";
$hasilRentan = $db->query($queryRentan)->fetchAll();
echo "Jumlah data bocor: " . count($hasilRentan) . " buku tampil semua!\n\n";

echo "=== 2. VERSI AMAN (PDO Prepared Statement) ===\n";
$stmt = $db->prepare("SELECT * FROM buku WHERE judul = :judul");
$stmt->execute(['judul' => $inputPenyerang]);
$hasilAman = $stmt->fetchAll();
echo "Jumlah data ditemukan: " . count($hasilAman) . " buku (Payload dianggap teks biasa, serangan gagal).\n";