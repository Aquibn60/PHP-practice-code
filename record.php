<?php
$records = [
    ['id' => 1, 'name' => 'Aquib', 'status' => 'Present'],
    ['id' => 2, 'name' => 'Shahan', 'status' => 'Absent'],
    ['id' => 3, 'name' => 'Saif', 'status' => 'Present'],
    ['id' => 4, 'name' => 'Kaif', 'status' => 'Cheating Detected'],
    ['id' => 5, 'name' => 'Nitisha', 'status' => 'Present']
    ];
foreach ($records as $record) {
    if ($record['status'] == 'Absent') 
        continue;
    if ($record['status'] == 'Cheating Detected') {
        break;
    }
    echo "Record {$record['id']}: {$record['name']} - Confirmed<br>";
}
?>