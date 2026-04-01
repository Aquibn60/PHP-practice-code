<?php
$records = [
    ['id' => 1, 'name' => 'John', 'status' => 'Present'],
    ['id' => 2, 'name' => 'Sarah', 'status' => 'Absent'],
    ['id' => 3, 'name' => 'Mike', 'status' => 'Present'],
    ['id' => 4, 'name' => 'Emily', 'status' => 'Absent'],
    ['id' => 5, 'name' => 'David', 'status' => 'Present'],
    ['id' => 6, 'name' => 'Lisa', 'status' => 'Cheating Detected'],
    ['id' => 7, 'name' => 'James', 'status' => 'Present'],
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