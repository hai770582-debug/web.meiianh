<?php
include('../../config/config.php');

if (isset($_POST['themdanhmuc'])) {
    $tenloaisp = $_POST['tendanhmuc'];
    $thutu = $_POST['thutu'];

    $sql_them = "INSERT INTO danhmuc(tendanhmuc, thutu) 
                 VALUES ('".$tenloaisp."', '".$thutu."')";
    mysqli_query($mysqli, $sql_them);

    header('Location: ../../index.php?action=quanlydanhmucsanpham');

} elseif(isset($_POST['suadanhmuc'])) {
    $id = $_GET['iddanhmuc'];
    $tenloaisp = $_POST['tendanhmuc'];
    $thutu = $_POST['thutu'];

    $sql_update = "UPDATE danhmuc SET tendanhmuc='".$tenloaisp."', thutu='".$thutu."' WHERE id_danhmuc='".$id."'";
    mysqli_query($mysqli, $sql_update);

    header('Location: ../../index.php?action=quanlydanhmucsanpham');
} else {
    $id = $_GET['iddanhmuc'];
    $sql_xoa = "DELETE FROM danhmuc WHERE id_danhmuc='".$id."'";
    mysqli_query($mysqli, $sql_xoa);
    header('Location: ../../index.php?action=quanlydanhmucsanpham');
}
?>