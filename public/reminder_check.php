<?php
date_default_timezone_set('Asia/Manila');
session_start();
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

if (($_SESSION['user_role'] ?? '') !== 'elder' || !isset($_SESSION['user_id'])) {
    echo json_encode(['upcoming' => [], 'error' => 'Not logged in']);
    exit;
}

$userId = (int) $_SESSION['user_id'];
$db = Database::getInstance();

$stmt = $db->prepare("
    SELECT 
        m.mdn_id,
        m.mdn_Name,
        m.mdn_Dosage,
        ms.ms_id,
        ms.ms_ScheduledTime,
        COALESCE(dl.dl_id, 0) as dl_id,
        COALESCE(dl.dl_Status, 'pending') as dl_Status
    FROM tbl_medication m
    JOIN tbl_medicationschedule ms ON m.mdn_id = ms.mdn_id
    LEFT JOIN tbl_doselog dl ON ms.ms_id = dl.ms_id AND dl.dl_ScheduledDate = CURDATE() AND dl.user_id = ?
    WHERE m.user_id = ? 
        AND ms.ms_IsActive = 1
        AND (ms.ms_DaysOfWeek = 'Everyday' OR FIND_IN_SET(DATE_FORMAT(NOW(), '%a'), ms.ms_DaysOfWeek) > 0)
    ORDER BY ms.ms_ScheduledTime ASC
");
$stmt->execute([$userId, $userId]);
$medicines = $stmt->fetchAll();

$upcoming = [];
$now = new DateTime();
$nowTime = $now->format('H:i');

foreach ($medicines as $med) {
    $schedTime = $med['ms_ScheduledTime'];
    $status = $med['dl_Status'];
    
    if ($status === 'taken' || $status === 'missed') {
        continue;
    }
    
    $schedDateTime = DateTime::createFromFormat('H:i:s', $schedTime);
    $schedMinutes = ($schedDateTime->format('H') * 60) + (int)$schedDateTime->format('i');
    $nowMinutes = ($now->format('H') * 60) + (int)$now->format('i');
    
    $minutesUntilDue = $schedMinutes - $nowMinutes;
    $minutesSinceDue = $nowMinutes - $schedMinutes;
    
    if (($minutesUntilDue >= -30 && $minutesUntilDue <= 30) || ($minutesSinceDue >= 0 && $minutesSinceDue <= 60)) {
        $upcoming[] = [
            'ms_id'    => (int)$med['ms_id'],
            'dl_id'    => (int)$med['dl_id'],
            'name'     => $med['mdn_Name'],
            'dosage'   => $med['mdn_Dosage'],
            'time'     => $schedTime,
            'timeFormatted' => date('g:i A', strtotime($schedTime)),
            'minutesUntil' => $minutesUntilDue,
            'isOverdue' => $minutesSinceDue > 0,
        ];
    }
}

echo json_encode([
    'upcoming'    => $upcoming,
    'count'       => count($upcoming),
    'timestamp'   => time(),
]);
