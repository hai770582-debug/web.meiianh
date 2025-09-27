<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Chủ</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
<?php
$sql_pro = "SELECT * FROM sanpham,danhmuc WHERE danhmuc.id_danhmuc=sanpham.id_danhmuc ORDER BY sanpham.id_sanpham DESC LIMIT 5";
$query_pro = mysqli_query($mysqli, $sql_pro);

echo '<h3>Sản Phẩm Mới Nhất</h3>';
echo '<ul class="product list">';
while ($row = mysqli_fetch_array($query_pro)) {
    ?>
    <li>
        <a href="index.php?quanly=sanpham&id=<?php echo $row['id_sanpham']; ?>">
            <img src="admincp/modules/quanlysp/uploads/<?php echo htmlspecialchars($row['hinhanh']); ?>">
            <p class="title product">Tên Sản Phẩm: <?php echo htmlspecialchars($row['tensanpham']); ?></p>
            <p class="price product">Giá : <?php echo number_format($row['giasp']); ?> vnd</p>
        </a>
    </li>
    <?php
}
echo '</ul>';
?>
</body>
</html>