<?php
if (isset($_GET['id']) && $_GET['id'] != '') {
    $id_danhmuc = $_GET['id'];
    
    $sql_cate = "SELECT * FROM danhmuc WHERE id_danhmuc = '$id_danhmuc' LIMIT 1";
    $query_cate = mysqli_query($mysqli, $sql_cate);
    $row_cate = mysqli_fetch_array($query_cate);

    if ($row_cate) {
        $sql_pro = "SELECT * FROM sanpham WHERE id_danhmuc = '$id_danhmuc' ORDER BY id_sanpham DESC";
        $query_pro = mysqli_query($mysqli, $sql_pro);

        echo '<h3>Danh mục sản phẩm: ' . htmlspecialchars($row_cate['tendanhmuc']) . '</h3>';
        echo '<ul class="product list">';
        $has_product = false;
        while ($row_pro = mysqli_fetch_array($query_pro)) {
            $has_product = true;
            ?>
            <li>
                <a href="index.php?quanly=sanpham&id=<?php echo $row_pro['id_sanpham']; ?>">
                    <img src="admincp/modules/quanlysp/uploads/<?php echo htmlspecialchars($row_pro['hinhanh']); ?>">
                    <p class="title product">Tên Sản Phẩm: <?php echo htmlspecialchars($row_pro['tensanpham']); ?></p>
                    <p class="price product">Giá : <?php echo number_format($row_pro['giasp']); ?> vnd</p>
                </a>
            </li>
            <?php
        }
        echo '</ul>';
        if (!$has_product) {
            echo '<p>Không có sản phẩm nào trong danh mục này.</p>';
        }
    } else {
        echo '<h3>Không tìm thấy danh mục sản phẩm.</h3>';
    }
} else {
    echo '<h3>Không tìm thấy danh mục sản phẩm.</h3>';
}
?>