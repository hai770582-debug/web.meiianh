<?php
    $sql_lietke_sp="SELECT * FROM sanpham , danhmuc where sanpham.id_danhmuc=danhmuc.id_danhmuc ORDER BY id_sanpham DESC";
    $row_lietke_sp = mysqli_query($mysqli, $sql_lietke_sp);
?>
<p>Liệt kê danh mục</p>
<table style="width:100%" border="1" style="border-collapse: collapse;">
  <tr>
    <th>Id</th>
    <th>Tên sản phẩm</th>
    <th>Mã sản phẩm</th>
    <th>Giá sản phẩm</th>
    <th>Số lượng sản phẩm</th>
    <th>Danh mục sản phẩm</th>
    <th>Hình ảnh sản phẩm</th>
    <th>Tóm tắt sản phẩm</th>
    <th>Nội dung sản phẩm</th>
    <th>Tình trạng sản phẩm</th>
  
  </tr>
  <?php
  $i = 0;
  while($row = mysqli_fetch_array($row_lietke_sp)){
    $i++;
  ?>
  <tr>
    <td><?php echo $i ?></td>
    <td><?php echo $row['tensanpham'] ?></td>
    <td><?php echo $row['masp'] ?></td>
    <td><?php echo $row['giasp'] ?></td>
    <td><?php echo $row['soluong'] ?></td>
    <td><?php echo $row['tendanhmuc'] ?></td>
    <td><img src="modules/quanlysp/uploads/<?php echo $row['hinhanh'] ?>"width="150px"></td>
    <td><?php echo $row['tomtat'] ?></td>
    <td><?php echo $row['noidung'] ?></td>
    <td><?php if( $row['tinhtrang'] ==1){
      echo 'Kích hoạt';
    }else{
      echo 'Ẩn';
    }
    ?>
    </td>
  </tr>
    <td><a href="modules/quanlysp/xuly.php?idsanpham=<?php echo $row['id_sanpham']?>">Xóa</a> | <a href="modules/quanlysp/sua.php?idsanpham=<?php echo $row['id_sanpham']?>">Sửa</a>
  <?php
  }
  ?>
</table>