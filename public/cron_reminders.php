<?php
date_default_timezone_set('Asia/Manila');
require_once __DIR__ . '/../config/Database.php';

$db = Database::getInstance();

$stmt = $db->prepare("
    SELECT 
        u.user_id,
        u.user_FirstName,
        u.user_LastName,
        cm.cm_id,
        cm.cm_FirstName as cm_FirstName,
        cm.cm_LastName as cm_LastName,
        m.mdn_Name,
        m.mdn_Dosage,
        ms.ms_ScheduledTime,
        COALESCE(dl.dl_id, 0) as dl_id,
        COALESCE(dl.dl_Status, 'pending') as dl_Status,
        lnk.lnk_LinkedAt
    FROM tbl_medicationschedule ms
    JOIN tbl_medication m ON ms.mdn_id = m.mdn_id
    JOIN tbl_user u ON m.user_id = u.user_id
    LEFT JOIN tbl_eldercomanagerlink lnk ON u.user_id = lnk.user_id
    LEFT JOIN tbl_comanager cm ON lnk.cm_id = cm.cm_id
    LEFT JOIN tbl_doselog dl ON ms.ms_id = dl.ms_id AND dl.dl_ScheduledDate = CURDATE() AND dl.user_id = u.user_id
    WHERE ms.ms_IsActive = 1
        AND (ms.ms_DaysOfWeek = 'Everyday' OR FIND_IN_SET(DATE_FORMAT(NOW(), '%a'), ms.ms_DaysOfWeek) > 0)
    ORDER BY ms.ms_ScheduledTime ASC
");
$stmt->execute();
$schedules = $stmt->fetchAll();

$now = new DateTime();
$reminders = [];

foreach ($schedules as $sched) {
    $status = $sched['dl_Status'];
    if ($status === 'taken' || $status === 'missed') {
        continue;
    }
    
    $schedTime = DateTime::createFromFormat('H:i:s', $sched['ms_ScheduledTime']);
    $schedMinutes = ($schedTime->format('H') * 60) + (int)$schedTime->format('i');
    $nowMinutes = ($now->format('H') * 60) + (int)$now->format('i');
    
    $minutesUntilDue = $schedMinutes - $nowMinutes;
    $minutesSinceDue = $nowMinutes - $schedMinutes;
    
    if (($minutesUntilDue >= -15 && $minutesUntilDue <= 15) || ($minutesSinceDue >= 0 && $minutesSinceDue <= 30)) {
        $elderName = trim(($sched['user_FirstName'] ?? '') . ' ' . ($sched['user_LastName'] ?? ''));
        $managerName = trim(($sched['cm_FirstName'] ?? '') . ' ' . ($sched['cm_LastName'] ?? ''));
        
        $reminders[] = [
            'elder_id'     => $sched['user_id'],
            'elder_name'   => $elderName,
            'manager_id'   => $sched['cm_id'],
            'manager_name' => $managerName ?: 'Manager',
            'medicine'     => $sched['mdn_Name'],
            'dosage'       => $sched['mdn_Dosage'],
            'time'         => $sched['ms_ScheduledTime'],
            'minutes_until' => $minutesUntilDue,
            'is_overdue'   => $minutesSinceDue > 0,
            'last_log_status' => $sched['dl_Status'],
        ];
    }
}

echo json_encode([
    'status'    => 'ok',
    'timestamp' => time(),
    'reminders' => count($reminders),
    'details'   => $reminders,
]);
