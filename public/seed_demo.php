<?php
/**
 * WarmBee Demo Seeder  —  v3 (Complete Overhaul)
 *
 * • 9 unique elders  (3 per manager, no sharing)
 * • Each elder has different medications, conditions, blood type, allergies
 * • Past 30-day dose logs with proper dl_ActionTimestamp so history view shows data
 * • Varied realistic adherence per elder
 * • Appointments and affirmation messages per manager-elder pair
 *
 * Run: php public/seed_demo.php
 */
date_default_timezone_set('Asia/Manila');
require_once __DIR__ . '/../config/database.php';

try {
    $db = Database::getInstance();
    $db->exec("SET time_zone = '+08:00';");

    /* ── 1. CLEAN SLATE ─────────────────────────────────────────────────────── */
    $db->exec("SET FOREIGN_KEY_CHECKS = 0;");
    foreach ([
        'tbl_doselog','tbl_misseddosealert','tbl_medicationschedule','tbl_medication',
        'tbl_affirmationmessage','tbl_appointment','tbl_emergencycontact','tbl_sosalert',
        'tbl_eldercomanagerlink','tbl_user','tbl_comanager',
    ] as $t) { $db->exec("TRUNCATE TABLE $t"); }
    $db->exec("SET FOREIGN_KEY_CHECKS = 1;");
    echo "✅ Database cleared.\n";

    /* ── 2. MANAGERS ────────────────────────────────────────────────────────── */
    $pw = password_hash('password123', PASSWORD_DEFAULT);
    $pin = password_hash('1234', PASSWORD_DEFAULT);

    $stmtMgr = $db->prepare(
        "INSERT INTO tbl_comanager (cm_FirstName, cm_LastName, cm_Email, cm_Password, cm_PhoneNumber)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmtMgr->execute(['Elisha Jessel P.',      'Hayag',     'elisha@warmbee.com',     $pw, '09123456789']); $cmId1 = $db->lastInsertId();
    $stmtMgr->execute(['Ia Kassandra P.',       'Bañares',   'ia@warmbee.com',         $pw, '09123456788']); $cmId2 = $db->lastInsertId();
    $stmtMgr->execute(['Jhon Erich',            'Dela Cruz', 'jhonerich@warmbee.com',  $pw, '09123456787']); $cmId3 = $db->lastInsertId();
    echo "✅ Managers created.\n";

    /* ── 3. ELDER DEFINITIONS ───────────────────────────────────────────────── */
    /*
     *  Each entry:  [first, last, phone, code, blood, allergies, photo, adherence%, meds[], appt, affirmation]
     *
     *  Manager 1 (Elisha)   → Elders 1-3
     *  Manager 2 (Ia)       → Elders 4-6
     *  Manager 3 (Jhon)     → Elders 7-9
     */
    $elderDefs = [

        /* ── Elisha's elders ──────────────────────────────────────────────── */
        [
            'first'=>'Maria','last'=>'Santos','phone'=>'09181234561',
            'code'=>'WB-MS1234','blood'=>'O+','allergies'=>'Penicillin',
            'photo'=>'assets/images/demo/elder1.png',
            'adherence'=>92, // very good
            'meds'=>[
                ['name'=>'Amlodipine','dose'=>'5mg','time'=>'08:00:00','stock'=>28,'photo'=>'assets/images/demo/med1.png','notes'=>'For hypertension. Take with water.'],
                ['name'=>'Aspirin',   'dose'=>'80mg','time'=>'12:00:00','stock'=>60,'photo'=>'assets/images/demo/med2.png','notes'=>'Antiplatelet. Take after meal.'],
                ['name'=>'Atorvastatin','dose'=>'20mg','time'=>'21:00:00','stock'=>30,'photo'=>'assets/images/demo/med3.png','notes'=>'Take at bedtime.'],
            ],
            'emergency'=>['Elisha Hayag','Daughter','09191111111'],
            'appt_doctor'=>'Dr. Reyes (Cardiologist)','appt_loc'=>"St. Luke's Medical Center",'appt_days'=>3,
            'affirmation'=>"Good morning Mama! Don't forget your morning medicines. We love you! 💛",
            'manager_id'=>null, // filled below
        ],
        [
            'first'=>'Roberto','last'=>'Dela Cruz','phone'=>'09181234562',
            'code'=>'WB-RD5678','blood'=>'A+','allergies'=>'Sulfa drugs',
            'photo'=>'assets/images/demo/elder2.png',
            'adherence'=>75, // moderate
            'meds'=>[
                ['name'=>'Metformin',  'dose'=>'500mg','time'=>'07:00:00','stock'=>45,'photo'=>'assets/images/demo/med2.png','notes'=>'For diabetes. Take with breakfast.'],
                ['name'=>'Losartan',   'dose'=>'50mg', 'time'=>'08:00:00','stock'=>30,'photo'=>'assets/images/demo/med1.png','notes'=>'For blood pressure.'],
                ['name'=>'Omeprazole', 'dose'=>'20mg', 'time'=>'07:00:00','stock'=>20,'photo'=>'assets/images/demo/med3.png','notes'=>'Take before meals.'],
            ],
            'emergency'=>['Elisha Hayag','Caregiver','09191111112'],
            'appt_doctor'=>'Dr. Santos (Internist)','appt_loc'=>'Philippine General Hospital','appt_days'=>7,
            'affirmation'=>"Lolo Roberto, take your medicines on time today. We are always thinking of you!",
            'manager_id'=>null,
        ],
        [
            'first'=>'Consuelo','last'=>'Macaraeg','phone'=>'09181234563',
            'code'=>'WB-CM9012','blood'=>'B+','allergies'=>'None',
            'photo'=>'assets/images/demo/elder3.png',
            'adherence'=>60, // needs improvement
            'meds'=>[
                ['name'=>'Levothyroxine','dose'=>'50mcg','time'=>'06:30:00','stock'=>14,'photo'=>'assets/images/demo/med3.png','notes'=>'Take on empty stomach 30 min before breakfast.'],
                ['name'=>'Calcium + D3', 'dose'=>'500mg', 'time'=>'13:00:00','stock'=>60,'photo'=>'assets/images/demo/med1.png','notes'=>'Take with meal.'],
            ],
            'emergency'=>['Elisha Hayag','Family Caregiver','09191111113'],
            'appt_doctor'=>'Dr. Cruz (Endocrinologist)','appt_loc'=>'Makati Medical Center','appt_days'=>14,
            'affirmation'=>"Hi Lola Consuelo! Your health is our priority. Please take your thyroid medicine first thing in the morning!",
            'manager_id'=>null,
        ],

        /* ── Ia Kassandra's elders ────────────────────────────────────────── */
        [
            'first'=>'Luisa','last'=>'Bautista','phone'=>'09181234564',
            'code'=>'WB-LB3456','blood'=>'AB+','allergies'=>'Ibuprofen',
            'photo'=>'assets/images/demo/elder1.png',
            'adherence'=>88,
            'meds'=>[
                ['name'=>'Glimepiride', 'dose'=>'2mg',  'time'=>'07:00:00','stock'=>30,'photo'=>'assets/images/demo/med2.png','notes'=>'For type 2 diabetes. Take before breakfast.'],
                ['name'=>'Amlodipine',  'dose'=>'10mg', 'time'=>'09:00:00','stock'=>30,'photo'=>'assets/images/demo/med1.png','notes'=>'For hypertension.'],
                ['name'=>'Furosemide',  'dose'=>'40mg', 'time'=>'08:00:00','stock'=>20,'photo'=>'assets/images/demo/med3.png','notes'=>'Diuretic. Take in the morning.'],
            ],
            'emergency'=>['Ia Kassandra Bañares','Granddaughter','09192222221'],
            'appt_doctor'=>'Dr. Lim (Nephrologist)','appt_loc'=>"St. Luke's BGC",'appt_days'=>5,
            'affirmation'=>"Lola Luisa, you are doing amazing! Remember to drink lots of water with your Furosemide today!",
            'manager_id'=>null,
        ],
        [
            'first'=>'Eduardo','last'=>'Reyes','phone'=>'09181234565',
            'code'=>'WB-ER7890','blood'=>'O-','allergies'=>'Aspirin',
            'photo'=>'assets/images/demo/elder2.png',
            'adherence'=>95, // excellent
            'meds'=>[
                ['name'=>'Warfarin',    'dose'=>'5mg',   'time'=>'17:00:00','stock'=>30,'photo'=>'assets/images/demo/med1.png','notes'=>'Blood thinner. Same time every day.'],
                ['name'=>'Bisoprolol',  'dose'=>'5mg',   'time'=>'08:00:00','stock'=>30,'photo'=>'assets/images/demo/med2.png','notes'=>'Beta blocker. Do not skip doses.'],
                ['name'=>'Pantoprazole','dose'=>'40mg',  'time'=>'07:30:00','stock'=>28,'photo'=>'assets/images/demo/med3.png','notes'=>'Take 30 min before breakfast.'],
            ],
            'emergency'=>['Ia Kassandra Bañares','Caregiver','09192222222'],
            'appt_doctor'=>'Dr. Tan (Cardiologist)','appt_loc'=>'The Medical City','appt_days'=>2,
            'affirmation'=>"Good job Lolo Eddie! You have been taking your medicines perfectly this week. Keep it up!",
            'manager_id'=>null,
        ],
        [
            'first'=>'Remedios','last'=>'Garcia','phone'=>'09181234566',
            'code'=>'WB-RG1234','blood'=>'A-','allergies'=>'Codeine',
            'photo'=>'assets/images/demo/elder3.png',
            'adherence'=>70,
            'meds'=>[
                ['name'=>'Gabapentin',  'dose'=>'300mg', 'time'=>'09:00:00','stock'=>30,'photo'=>'assets/images/demo/med3.png','notes'=>'For nerve pain.'],
                ['name'=>'Pregabalin',  'dose'=>'75mg',  'time'=>'21:00:00','stock'=>30,'photo'=>'assets/images/demo/med2.png','notes'=>'For fibromyalgia.'],
                ['name'=>'Paracetamol', 'dose'=>'500mg', 'time'=>'12:00:00','stock'=>50,'photo'=>'assets/images/demo/med1.png','notes'=>'As needed for pain.'],
            ],
            'emergency'=>['Ia Kassandra Bañares','Granddaughter','09192222223'],
            'appt_doctor'=>'Dr. Morales (Neurologist)','appt_loc'=>'Asian Hospital','appt_days'=>10,
            'affirmation'=>"Lola Reme, hang in there! You are so strong. Take your nerve medicines on time today!",
            'manager_id'=>null,
        ],

        /* ── Jhon Erich's elders ──────────────────────────────────────────── */
        [
            'first'=>'Francisco','last'=>'Torres','phone'=>'09181234567',
            'code'=>'WB-FT5678','blood'=>'B-','allergies'=>'None',
            'photo'=>'assets/images/demo/elder1.png',
            'adherence'=>82,
            'meds'=>[
                ['name'=>'Allopurinol', 'dose'=>'300mg', 'time'=>'08:00:00','stock'=>30,'photo'=>'assets/images/demo/med1.png','notes'=>'For gout. Take after meals.'],
                ['name'=>'Colchicine',  'dose'=>'0.6mg', 'time'=>'20:00:00','stock'=>20,'photo'=>'assets/images/demo/med3.png','notes'=>'For gout flare prevention.'],
                ['name'=>'Naproxen',    'dose'=>'250mg', 'time'=>'12:00:00','stock'=>15,'photo'=>'assets/images/demo/med2.png','notes'=>'Anti-inflammatory. Take with food.'],
            ],
            'emergency'=>['Jhon Erich Dela Cruz','Grandson','09193333331'],
            'appt_doctor'=>'Dr. Villanueva (Rheumatologist)','appt_loc'=>'Perpetual Help Hospital','appt_days'=>4,
            'affirmation'=>"Lolo Pacing! We are always here for you. Remember your gout medicines after dinner!",
            'manager_id'=>null,
        ],
        [
            'first'=>'Norma','last'=>'Aquino','phone'=>'09181234568',
            'code'=>'WB-NA9012','blood'=>'AB-','allergies'=>'Latex (not a drug)',
            'photo'=>'assets/images/demo/elder2.png',
            'adherence'=>97, // near perfect
            'meds'=>[
                ['name'=>'Donepezil',   'dose'=>'5mg',   'time'=>'21:00:00','stock'=>30,'photo'=>'assets/images/demo/med2.png','notes'=>'For dementia. Take at bedtime.'],
                ['name'=>'Memantine',   'dose'=>'10mg',  'time'=>'08:00:00','stock'=>30,'photo'=>'assets/images/demo/med1.png','notes'=>'For Alzheimer\'s.'],
                ['name'=>'Vitamin B12', 'dose'=>'500mcg','time'=>'07:00:00','stock'=>60,'photo'=>'assets/images/demo/med3.png','notes'=>'For nerve health.'],
            ],
            'emergency'=>['Jhon Erich Dela Cruz','Grandson','09193333332'],
            'appt_doctor'=>'Dr. Pascual (Neurologist/Geriatrician)','appt_loc'=>'NKTI','appt_days'=>6,
            'affirmation'=>"Lola Norma, we love you so much! You have been so consistent with your medicines — we are so proud!",
            'manager_id'=>null,
        ],
        [
            'first'=>'Alfredo','last'=>'Castillo','phone'=>'09181234569',
            'code'=>'WB-AC3456','blood'=>'O+','allergies'=>'Sulfa, Penicillin',
            'photo'=>'assets/images/demo/elder3.png',
            'adherence'=>65,
            'meds'=>[
                ['name'=>'Insulin Glargine','dose'=>'20 units','time'=>'22:00:00','stock'=>3,'photo'=>'assets/images/demo/med1.png','notes'=>'Inject at same time each night.'],
                ['name'=>'Metformin',       'dose'=>'1000mg',  'time'=>'07:30:00','stock'=>30,'photo'=>'assets/images/demo/med2.png','notes'=>'Take with breakfast.'],
                ['name'=>'Sitagliptin',     'dose'=>'100mg',   'time'=>'08:00:00','stock'=>7, 'photo'=>'assets/images/demo/med3.png','notes'=>'Once daily. Can take with or without food.'],
            ],
            'emergency'=>['Jhon Erich Dela Cruz','Grandson','09193333333'],
            'appt_doctor'=>'Dr. Domingo (Endocrinologist/Diabetologist)','appt_loc'=>'Jose Reyes Memorial Hospital','appt_days'=>8,
            'affirmation'=>"Lolo Fred, your blood sugar control depends on taking medicines on time. We are checking on you!",
            'manager_id'=>null,
        ],
    ];

    // Assign manager IDs
    $managerAssignment = [$cmId1, $cmId1, $cmId1, $cmId2, $cmId2, $cmId2, $cmId3, $cmId3, $cmId3];
    foreach ($elderDefs as $i => &$def) {
        $def['manager_id'] = $managerAssignment[$i];
    }
    unset($def);

    /* ── 4. INSERT ELDERS ───────────────────────────────────────────────────── */
    $stmtUser = $db->prepare(
        "INSERT INTO tbl_user (user_FirstName, user_LastName, user_PhoneNumber, user_PIN, user_PairingCode, user_BloodType, user_Allergies, user_PhotoURL)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmtLink = $db->prepare("INSERT INTO tbl_eldercomanagerlink (user_id, cm_id) VALUES (?, ?)");

    $elderIds = [];
    foreach ($elderDefs as &$def) {
        $stmtUser->execute([
            $def['first'], $def['last'], $def['phone'], $pin,
            $def['code'], $def['blood'], $def['allergies'], $def['photo'],
        ]);
        $eid = (int)$db->lastInsertId();
        $def['id'] = $eid;
        $elderIds[] = $eid;
        $stmtLink->execute([$eid, $def['manager_id']]);
    }
    unset($def);
    echo "✅ 9 unique elders created and linked (3 per manager).\n";

    /* ── 5. MEDICATIONS + 30-DAY DOSE HISTORY ──────────────────────────────── */
    $stmtMed   = $db->prepare(
        "INSERT INTO tbl_medication (user_id, mdn_Name, mdn_Dosage, mdn_StockCount, mdn_PhotoURL, mdn_Notes)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmtSched = $db->prepare(
        "INSERT INTO tbl_medicationschedule (mdn_id, ms_ScheduledTime, ms_DaysOfWeek) VALUES (?, ?, 'Everyday')"
    );
    $stmtLog   = $db->prepare(
        "INSERT INTO tbl_doselog (ms_id, user_id, dl_ScheduledDate, dl_Status, dl_ActionTimestamp)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmtAlert = $db->prepare(
        "INSERT INTO tbl_misseddosealert (dl_id, user_id, mds_AlertSentAt, mds_Acknowledged)
         VALUES (?, ?, ?, 0)"
    );

    $today = new DateTime();

    foreach ($elderDefs as &$def) {
        $eid       = $def['id'];
        $adherence = $def['adherence']; // % chance of 'taken'
        $msEntries = [];

        foreach ($def['meds'] as $med) {
            $stmtMed->execute([$eid, $med['name'], $med['dose'], $med['stock'], $med['photo'], $med['notes']]);
            $mdnId = (int)$db->lastInsertId();

            $stmtSched->execute([$mdnId, $med['time']]);
            $msId = (int)$db->lastInsertId();

            $msEntries[] = ['ms_id' => $msId, 'time' => $med['time']];
        }

        // 30 days history (day -30 to day -1 = past only; day 0 = today)
        for ($dayOffset = 30; $dayOffset >= 0; $dayOffset--) {
            $date = (clone $today)->modify("-{$dayOffset} days")->format('Y-m-d');

            foreach ($msEntries as $ms) {
                if ($dayOffset === 0) {
                    // Today: pending for future-scheduled doses, otherwise realistic
                    $schedDt = new DateTime($date . ' ' . $ms['time']);
                    if ($schedDt > $today) {
                        // Dose is in the future today → pending (no log needed by seeder)
                        // We skip inserting it and let the app handle it
                        continue;
                    }
                    // Already past for today → mark taken or missed
                    $roll = rand(1, 100);
                    $status = ($roll <= $adherence) ? 'taken' : 'missed';
                } else {
                    // Past days: weighted by adherence + natural variance
                    // Introduce occasional multi-day streaks of missing
                    $roll = rand(1, 100);
                    // Slightly lower adherence chance to produce some missed streaks
                    $threshold = $adherence - rand(0, 10);
                    $status = ($roll <= $threshold) ? 'taken' : 'missed';
                }

                // Compute a realistic action timestamp
                if ($status === 'taken') {
                    // Taken within 0-45 min of scheduled time
                    $schedDt = new DateTime($date . ' ' . $ms['time']);
                    $schedDt->modify('+' . rand(0, 45) . ' minutes');
                    $actionTs = $schedDt->format('Y-m-d H:i:s');
                } else {
                    // Missed: action timestamp is ~1h after scheduled time
                    $schedDt = new DateTime($date . ' ' . $ms['time']);
                    $schedDt->modify('+' . rand(60, 120) . ' minutes');
                    $actionTs = $schedDt->format('Y-m-d H:i:s');
                }

                $stmtLog->execute([$ms['ms_id'], $eid, $date, $status, $actionTs]);

                // For missed doses, create a misseddosealert so Notifications tab shows them
                if ($status === 'missed') {
                    $dlId = (int)$db->lastInsertId();
                    // Alert is sent 2 hours after the missed schedule time
                    $alertDt = new DateTime($date . ' ' . $ms['time']);
                    $alertDt->modify('+2 hours');
                    $alertTs = $alertDt->format('Y-m-d H:i:s');
                    // Only mark unread (Acknowledged=0) for the last 7 days to avoid notification flood
                    $isRecent = $dayOffset <= 7 ? 0 : 1;
                    $stmtAlert->execute([$dlId, $eid, $alertTs, ]);
                    // Update acknowledged status based on recency
                    if ($isRecent === 1) {
                        $lastAlertId = (int)$db->lastInsertId();
                        $db->prepare('UPDATE tbl_misseddosealert SET mds_Acknowledged = 1 WHERE mds_id = ?')
                           ->execute([$lastAlertId]);
                    }
                }
            }
        }
    }
    unset($def);
    echo "✅ Medications and 30-day dose history inserted for all 9 elders.\n";

    /* ── 6. EMERGENCY CONTACTS ──────────────────────────────────────────────── */
    $stmtEC = $db->prepare(
        "INSERT INTO tbl_emergencycontact (user_id, ec_ContactName, ec_Relationship, ec_PhoneNumber) VALUES (?, ?, ?, ?)"
    );
    foreach ($elderDefs as $def) {
        $stmtEC->execute([$def['id'], $def['emergency'][0], $def['emergency'][1], $def['emergency'][2]]);
    }
    echo "✅ Emergency contacts added.\n";

    /* ── 7. APPOINTMENTS ────────────────────────────────────────────────────── */
    $stmtAppt = $db->prepare(
        "INSERT INTO tbl_appointment (user_id, cm_id, apm_DoctorName, apm_Location, apm_DateTime, apm_ClinicalNotes) VALUES (?, ?, ?, ?, ?, ?)"
    );
    // Also add one past appointment so history shows something
    foreach ($elderDefs as $def) {
        // Upcoming appointment
        $upcomingDt = (clone $today)->modify("+{$def['appt_days']} days")->format('Y-m-d 10:00:00');
        $stmtAppt->execute([
            $def['id'], $def['manager_id'],
            $def['appt_doctor'], $def['appt_loc'], $upcomingDt,
            'Please bring all current medicines and latest lab results.'
        ]);
        // Past appointment (7-14 days ago)
        $pastDt = (clone $today)->modify('-' . rand(7,14) . ' days')->format('Y-m-d 09:00:00');
        $stmtAppt->execute([
            $def['id'], $def['manager_id'],
            $def['appt_doctor'], $def['appt_loc'], $pastDt,
            'Follow-up on current medications and blood work results.'
        ]);
    }
    echo "✅ Appointments added (upcoming + past) for all elders.\n";

    /* ── 8. AFFIRMATION MESSAGES ────────────────────────────────────────────── */
    $stmtAff = $db->prepare(
        "INSERT INTO tbl_affirmationmessage (user_id, cm_id, am_MessageContent, am_DisplayDate) VALUES (?, ?, ?, ?)"
    );
    foreach ($elderDefs as $def) {
        // Today's message
        $stmtAff->execute([$def['id'], $def['manager_id'], $def['affirmation'], $today->format('Y-m-d')]);
        // Yesterday's message (unread badge)
        $yesterday = (clone $today)->modify('-1 day')->format('Y-m-d');
        $stmtAff->execute([
            $def['id'], $def['manager_id'],
            'Just checking in! Hope you had a good day. We love you!',
            $yesterday
        ]);
    }
    echo "✅ Affirmation messages added.\n";

    /* ── 9. SOS HISTORY for some elders ────────────────────────────────────── */
    $stmtSos = $db->prepare(
        "INSERT INTO tbl_sosalert (user_id, sos_TriggeredAt, sos_CancelledAt) VALUES (?, ?, ?)"
    );
    // Only a couple of elders triggered SOS (for a realistic demo)
    $sosPairs = [
        [$elderDefs[2]['id'], '-15 days'], // Consuelo
        [$elderDefs[8]['id'], '-5 days'],  // Alfredo
    ];
    foreach ($sosPairs as [$uid, $offset]) {
        $trig = (clone $today)->modify($offset)->format('Y-m-d 14:30:00');
        $cancel = (clone $today)->modify($offset)->format('Y-m-d 14:35:00');
        $stmtSos->execute([$uid, $trig, $cancel]);
    }
    echo "✅ SOS alert history added.\n";

    /* ── SUMMARY ─────────────────────────────────────────────────────────────── */
    echo "\n🎉 SEEDING COMPLETE! 🎉\n\n";
    echo "Manager Logins (Password: password123):\n";
    echo "  - elisha@warmbee.com      → Lola Maria, Lolo Roberto, Lola Consuelo\n";
    echo "  - ia@warmbee.com          → Lola Luisa, Lolo Eduardo, Lola Remedios\n";
    echo "  - jhonerich@warmbee.com   → Lolo Francisco, Lola Norma, Lolo Alfredo\n\n";
    echo "Elder Logins (PIN: 1234):\n";
    $codes = [
        ['Maria Santos',      'WB-MS1234'],
        ['Roberto Dela Cruz', 'WB-RD5678'],
        ['Consuelo Macaraeg', 'WB-CM9012'],
        ['Luisa Bautista',    'WB-LB3456'],
        ['Eduardo Reyes',     'WB-ER7890'],
        ['Remedios Garcia',   'WB-RG1234'],
        ['Francisco Torres',  'WB-FT5678'],
        ['Norma Aquino',      'WB-NA9012'],
        ['Alfredo Castillo',  'WB-AC3456'],
    ];
    foreach ($codes as [$name, $code]) {
        echo "  - {$name}: {$code}\n";
    }

} catch (PDOException $e) {
    echo "❌ Database Error: " . $e->getMessage() . "\n";
}
