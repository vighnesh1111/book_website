<?php
// Old order-details page: tracking now lives in track.php.
$phone = $_POST['phone'] ?? $_GET['phone'] ?? '';
header('Location: track.php' . ($phone !== '' ? '?phone=' . urlencode($phone) : ''), true, 301);
exit;
