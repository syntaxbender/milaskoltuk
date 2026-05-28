<?php
header('Content-Type: application/json');
$dizin = opendir('./ups');
$files = [];
while($dosya = readdir($dizin)){
	if($dosya != ".." && $dosya != "."){
		$files[] = $dosya;
	}
}
if(count($files) == 0) echo json_encode(array(1, "")); else echo json_encode(array(0, $files));
?>