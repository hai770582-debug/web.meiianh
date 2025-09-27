<?php
include('../../config/config.php');
if (isset($_GET['iddanhmuc'])) {
    $id = $_GET['iddanhmuc'];
    $sql_sua_danhmucsp = "SELECT * FROM danhmuc WHERE id_danhmuc='$id' LIMIT 1";
    $result = mysqli_query($mysqli, $sql_sua_danhmucsp);
    $row = mysqli_fetch_array($result);
}
?>
<p>Sửa danh mục sản phẩm</p>
<table border="1" width="50%" style="border-collapse: collapse;">
    <form method="POST" action="xuly.php?iddanhmuc=<?php echo $row['id_danhmuc']; ?>">
        <tr>
            <th colspan="2">Điền danh mục sản phẩm</th>
        </tr>
        <tr>
            <td>Tên danh mục</td>
            <td><input type="text" name="tendanhmuc" value="<?php echo $row['tendanhmuc']; ?>"></td>
        </tr>
        <tr>
            <td>Thứ tự</td>
            <td><input type="text" name="thutu" value="<?php echo $row['thutu']; ?>"></td>
        </tr>
        <tr>
            <td colspan="2">
                <input type="submit" name="suadanhmuc" value="Cập nhật danh mục sản phẩm">
            </td>
        </tr>
    </form>
</table>