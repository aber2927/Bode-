<?php
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$number = $data['number'] ?? '';

if (empty($number)) {
    echo json_encode(['status' => 'error']);
    exit;
}

// نفس API الموجود في السكريبت الأصلي
$url = "https://api.twistmena.com/music/Dlogin/sendCode";

$payload = json_encode([
    "dial" => $number,
    "randomValue" => bin2hex(random_bytes(3))
]);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)'
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo json_encode(['status' => $httpCode == 200 ? 'success' : 'failed']);
?>