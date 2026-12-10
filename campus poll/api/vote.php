<?php

header('Content-Type: application/json');

$input =
json_decode(
file_get_contents('php://input'),
true
);

if(
!isset($input['option'])
||
empty($input['option'])
)
{
echo json_encode([
'error'=>'Invalid vote'
]);

exit;
}

$file = '../data/poll.json';

$fp = fopen($file,'r+');

flock($fp,LOCK_EX);

$data =
json_decode(
file_get_contents($file),
true
);

foreach(
$data['options']
as &$option
)
{
if(
$option['name']
===
htmlspecialchars(
$input['option']
)
)
{
$option['votes']++;
}
}

ftruncate($fp,0);
rewind($fp);

fwrite(
$fp,
json_encode(
$data,
JSON_PRETTY_PRINT
)
);

fflush($fp);

flock($fp,LOCK_UN);

fclose($fp);

echo json_encode($data);

?>