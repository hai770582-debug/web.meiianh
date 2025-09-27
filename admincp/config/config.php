<?php
$mysqli = new mysqli("localhost","root","","web.meiianh");


if ($mysqli->connect_errno) {
    echo "Kết nối MySQLi lỗi: " . $mysqli->connect_error;
    exit();
}
?>