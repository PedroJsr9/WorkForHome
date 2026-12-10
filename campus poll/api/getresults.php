<?php

header('Content-Type: application/json');

$file = '../data/poll.json';

$data = json_decode(
file_get_contents($file),
true
);

echo json_encode($data);

?>