<form method="GET">
    <input name="keyword" placeholder="Tìm theo tên">
    <button>Tìm</button>
</form>


<?php

$data = file_get_contents("data.json");
$arr = json_decode($data, true);
$keyword = $_GET['keyword'] ?? "";

echo "<a href='create.php'>Thêm</a>";

echo "<br>";



foreach ($arr as $index => $sv) {

    if ($keyword != "" && stripos($sv['name'], $keyword) === false) continue;

    echo $sv['name'] . " - ";
    echo $sv['email'] . " - ";
    echo $sv['age'];

    echo " <a href='edit.php'>Sửa</a>";
    echo " <a href='delete.php'>Xóa</a>";

    echo "<br>";




}








?>