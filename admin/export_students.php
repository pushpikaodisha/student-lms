<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireStudentAdmin();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="students-export-' . date('Y-m-d') . '.csv"');

$out = fopen('php://output', 'w');
fputcsv($out, ['ID', 'NIC', 'Name', 'Course', 'Telephone', 'Address', 'Created At']);

$res = mysqli_query($conn, "SELECT id, nic, name, course, telephone, address, created_at FROM students WHERE role = 'student' ORDER BY name ASC");
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        fputcsv($out, [$row['id'], $row['nic'], $row['name'], $row['course'], $row['telephone'], $row['address'], $row['created_at']]);
    }
}
fclose($out);
exit;
