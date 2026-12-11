// Implemented by: [Khatouti Hana Hadil]
<?php

header('Content-Type: application/json');

$session_id = $_GET['session_id'];

$response = array(
    "present" => 20,
    "absent" => 5,
    "participated" => 15
);

echo json_encode($response);

?>
