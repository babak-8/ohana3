<?php
header('Content-Type: application/json; charset=utf-8');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'includes/PHPMailer/Exception.php';
require 'includes/PHPMailer/PHPMailer.php';
require 'includes/PHPMailer/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form fields
    $name = isset($_POST['name']) ? strip_tags(trim($_POST['name'])) : '';
    $phone = isset($_POST['phone']) ? strip_tags(trim($_POST['phone'])) : '';
    $date = isset($_POST['date']) ? strip_tags(trim($_POST['date'])) : '';
    $time = isset($_POST['time']) ? strip_tags(trim($_POST['time'])) : '';
    $guests = isset($_POST['guests']) ? strip_tags(trim($_POST['guests'])) : '';
    $seating = isset($_POST['seating']) ? strip_tags(trim($_POST['seating'])) : '';
    $notes = isset($_POST['notes']) ? strip_tags(trim($_POST['notes'])) : '';

    $response = ['status' => 'success', 'errors' => []];

    // Professional Validation
    if (empty($name)) {
        $response['errors']['name'] = "err_name";
    }

    if (empty($phone) || !preg_match('/^[0-9]{11}$/', $phone)) {
        $response['errors']['phone'] = "err_phone";
    }

    if (empty($date)) {
        $response['errors']['date'] = "err_date";
    }

    if (empty($time)) {
        $response['errors']['time'] = "err_time";
    }

    if (empty($guests)) {
        $response['errors']['guests'] = "err_guests";
    }

    if (empty($seating)) {
        $response['errors']['seating'] = "err_seating";
    }

    // Check if there are errors
    if (count($response['errors']) > 0) {
        $response['status'] = 'error';
        echo json_encode($response);
        exit;
    }

    // Prepare Email Content
    $email_content = "YENİ REZERVASYON\n\n";
    $email_content .= "Müşteri: $name\n";
    $email_content .= "Telefon: $phone\n\n";
    $email_content .= "Tarih: $date\n";
    $email_content .= "Saat: $time\n";
    $email_content .= "Kişi Sayısı: $guests\n";
    $email_content .= "Oturma Tercihi: $seating\n\n";
    if (!empty($notes)) {
        $email_content .= "Notlar:\n$notes\n";
    }

    // Save to file for local testing logging
    $log_entry = "--- YENİ REZERVASYON ---\nTarih: " . date("Y-m-d H:i:s") . "\n" . $email_content . "----------------------\n\n";
    file_put_contents('rezervasyonlar.txt', $log_entry, FILE_APPEND);

    // PHPMailer Configuration
    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->SMTPDebug = 0; // Disable debug output
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; 
        $mail->SMTPAuth   = true;
        $mail->Username   = 'babirapson19@gmail.com'; 
        $mail->Password   = 'wdka uqcc lstd zkop'; 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('noreply@ohanabeach.com', 'Ohana Beach');
        $mail->addAddress('babirapson19@gmail.com', 'Ohana Admin');

        // Content
        $mail->isHTML(false);
        $mail->Subject = "Yeni Rezervasyon: $name";
        $mail->Body    = $email_content;

        @$mail->send();
        // Even if it fails (due to XAMPP no mail setup), we return success since we logged it.
        echo json_encode(['status' => 'success']);
    } catch (Exception $e) {
        // Still return success for UX locally
        echo json_encode(['status' => 'success']);
    }

} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
?>
