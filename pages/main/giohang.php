<?php
session_start();
?>
<p>Giỏ hàng</p>
<table class="table-giohang">    
  <tr>  
    <th>Id</th>
    <th>Mã sản phẩm </th>
    <th>Tên sản phẩm</th>
    <th>Hình ảnh </th>
    <th>Số lượng </th>
    <th>Giá sản phẩm </th>
    <th>Thành tiền </th>
    <th>Quản lý </th>
  </tr>
<?php
if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0){
    $i = 0;
    $tongtien=0;
    foreach($_SESSION['cart'] as $cart_item){
        $i++;
        $thanhtien = $cart_item['soluong'] * $cart_item['giasp'];
        $tongtien += $thanhtien;
?>
  <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $cart_item['masp']; ?></td>
    <td><?php echo $cart_item['tensanpham']; ?></td>
    <td>
      <img src="admincp/modules/quanlysp/uploads/<?php echo htmlspecialchars($cart_item['hinhanh']); ?>" width="60px">
    </td>
    <td>
        <a href="pages/main/themgiohang.php?cong=<?php echo $cart_item['id']?>"><i class="fa-solid fa-square-plus"></i></a>
    <?php echo $cart_item['soluong']; ?>
        <a href="pages/main/themgiohang.php?tru=<?php echo $cart_item['id']?>"><i class="fa-solid fa-square-minus"></i></a>
</td>
    <td><?php echo number_format($cart_item['giasp'], 0, ',', '.'); ?> vnd</td>
    <td><?php echo number_format($thanhtien, 0, ',', '.'); ?> vnd</td>
    <td><a href="pages/main/themgiohang.php?xoa=<?php echo $cart_item['id']?>">Xóa</a></td>
  </tr>
<?php
    }
    ?>
    <tr>
    <td colspan="8"><p>Tổng tiền: <?php echo $tongtien ?>vnd</p><br/>
<a href="pages/main/themgiohang.php?xoatatca=1">Xóa tất cả</a>
</td>

</tr>
    <?php

}else{
?>
<tr>
    <td colspan="8"><p>Hiện tại giỏ hàng trống</p>
    
</td>
</tr>
<?php
}
?>

</table>