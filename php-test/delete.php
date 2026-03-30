<?php

$id = $_GET['id'];

$data = file_get_contents("data.json");
$arr = json_decode($data, true);

unset($arr[$id]);

$arr = array_values($arr);

file_put_contents("data.json", json_encode($arr));

header("Location: index.php");












?>