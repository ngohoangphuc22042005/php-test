<form method="POST">
    <input name="name" placeholder="Tên"><br>
    <input name="email" placeholder="Email"><br>
    <input name="age" placeholder="Tuổi"><br>
    <button>Lưu</button>
</form>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];

    if ($name == "") {
        echo "Tên không được để trống";
        return;
    }

    if ($email == "") {
        echo "Email không được để trống";
        return;
    }

    if ($age == "") {
        echo "Tuổi không được để trống";
        return;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Email không hợp lệ";
        return;
    }

    if (!is_numeric($age) || $age <= 0) {
        echo "Tuổi phải là số hợp lệ";
        return;
    }

    

    $data = file_get_contents("data.json");
    $arr = json_decode($data, true);

    $arr[] = [
        "name" => $name,
        "email" => $email,
        "age" => $age
    ];

    file_put_contents("data.json", json_encode($arr));
    header("Location: index.php");
    exit();
}
?>
