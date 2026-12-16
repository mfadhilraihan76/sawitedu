<?php

//Produksi khusus milik Petani yang sedang Login
$stmt_total = $pdo->prepare("SELECT SUM(berat) AS total FROM panen WHERE user_id = :user_id");
$stmt_total->execute([':user_id' => $user_id]);
$total_panen = $stmt_total->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Agenda Perawatan Terdekat yang bersangkutan dari database jadwal
$stmt_agenda = $pdo->prepare("SELECT * FROM jadwal WHERE user_id = :user_id AND tanggal >= CURDATE() ORDER BY tanggal ASC LIMIT 1");
$stmt_agenda->execute([':user_id' => $user_id]);
$agenda_dekat = $stmt_agenda->fetch(PDO::FETCH_ASSOC);
?>

