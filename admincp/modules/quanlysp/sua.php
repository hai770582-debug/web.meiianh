<?php

    include('../../config/config.php');
    $id_sanpham = $_GET['idsanpham'];
    $sql_cua_sp = "SELECT * FROM sanpham WHERE id_sanpham = '$id_sanpham' LIMIT 1";
    $query_cua_sp = mysqli_query($mysqli, $sql_cua_sp);
?>
<p>Sửa sản phẩm</p>
<table border="1" width="100%" style="border-collapse: collapse;">
<?php
while ($row = mysqli_fetch_array($query_cua_sp)) {
?>
<form method="POST" action="xuly.php?idsanpham=<?php echo $row['id_sanpham']; ?>" enctype="multipart/form-data">
    <tr>
        <th colspan="2">Điền thông tin sản phẩm</th>
    </tr>
    <tr>
        <td>Tên sản phẩm</td>
        <td><input type="text" name="tensanpham" value="<?php echo $row['tensanpham']; ?>"></td>
    </tr>
    <tr>
        <td>Mã sản phẩm</td>
        <td><input type="text" name="masp" value="<?php echo $row['masp']; ?>"></td>
    </tr>
    <tr>
        <td>Giá sản phẩm</td>
        <td><input type="text" name="giasp" value="<?php echo $row['giasp']; ?>"></td>
    </tr>
    <tr>
        <td>Số lượng</td>
        <td><input type="text" name="soluong" value="<?php echo $row['soluong']; ?>"></td>
    </tr>
    <tr>
        <td>Hình ảnh</td>
        <td>
            <input type="file" name="hinhanh">
            <img src="/web.meiianh/admincp/modules/quanlysp/uploads/<?php echo $row['hinhanh']; ?>" width="80px">
        </td>
    </tr>
    <tr>
        <td>Tóm tắt</td>
        <td><textarea rows="10" name="tomtat" style="resize:none"><?php echo $row['tomtat']; ?></textarea></td>
    </tr>
    <tr>
        <td>Nội dung</td>
        <td><textarea rows="10" name="noidung" style="resize:none"><?php echo $row['noidung']; ?></textarea></td>
    </tr>
    <tr>
<td>Danh mục sản phẩm</td>
<td>
    <select name="danhmuc">
        <?php
            $sql_danhmuc = "SELECT * FROM danhmuc ORDER BY id_danhmuc DESC";
            $query_danhmuc = mysqli_query($mysqli, $sql_danhmuc);
            while($row_danhmuc = mysqli_fetch_array($query_danhmuc)) {
                $selected = ($row_danhmuc['id_danhmuc'] == $row['id_danhmuc']) ? 'selected' : '';
                echo '<option value="'.$row_danhmuc['id_danhmuc'].'" '.$selected.'>'.$row_danhmuc['tendanhmuc'].'</option>';
            }
        ?>
    </select>
</td>
</tr>
    <tr>
        <td>Tình trạng</td>
        <td>
            <select name="tinhtrang">
                <option value="1" <?php if($row['tinhtrang'] == 1) echo 'selected'; ?>>Kích hoạt</option>
                <option value="0" <?php if($row['tinhtrang'] == 0) echo 'selected'; ?>>Ẩn</option>
            </select>
        </td>
    </tr>
    <tr>
        <td colspan="2">
            <input type="submit" name="suasanpham" value="Sửa sản phẩm">
        </td>
    </tr>
</form>
<?php
}
?>
</table>