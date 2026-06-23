<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

// Ambil data dari request
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Data tidak valid']);
    exit();
}

// Validasi data
$name = trim($input['name'] ?? '');
$phone = trim($input['phone'] ?? '');
$email = trim($input['email'] ?? '');
$event_type = trim($input['event_type'] ?? '');
$event_date = trim($input['event_date'] ?? '');
$location = trim($input['location'] ?? '');
$notes = trim($input['notes'] ?? '');

if (empty($name) || empty($phone) || empty($event_type) || empty($event_date) || empty($location)) {
    echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi!']);
    exit();
}

try {
    // Simpan ke database
    $stmt = $pdo->prepare("INSERT INTO booking (customer_name, customer_phone, customer_email, event_type, event_date, event_location, notes, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
    $result = $stmt->execute([$name, $phone, $email, $event_type, $event_date, $location, $notes]);
    
    if ($result) {
        $booking_id = $pdo->lastInsertId();
        
        // Kirim notifikasi ke WhatsApp admin (opsional)
        $adminPhone = '628123456789'; // Ganti dengan nomor admin
        $message = "🔔 *BOOKING BARU!* 🔔\n\n";
        $message .= "📝 *Detail Booking:*\n";
        $message .= "ID: #$booking_id\n";
        $message .= "Nama: $name\n";
        $message .= "Acara: $event_type\n";
        $message .= "Tanggal: $event_date\n";
        $message .= "Lokasi: $location\n";
        $message .= "No HP: $phone\n\n";
        $message .= "Segera konfirmasi booking ini!";
        
        // Bisa ditambahkan fitur kirim WA notifikasi ke admin
        
        echo json_encode([
            'success' => true, 
            'message' => 'Booking berhasil! Admin akan menghubungi Anda dalam 1x24 jam.',
            'booking_id' => $booking_id
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan booking']);
    }
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>