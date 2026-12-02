<?php
include 'db.php';
header('Content-type: text/csv');
header('Content-disposition: attachment; filename = menu.csv');
$output = fopen('php://output','w');
fputcsv($output, array('ID', 'DISH NAME', 'CATEGORY', 'FOOD TYPE', 'PRICE', 'AVAILABLE DATE', 'DESCRIPTION'));
$result = $conn->query('select * from menu');
while ($row = $result->fetch_assoc()){
    fputcsv($output, $row);
}
?>