<?php
session_start();
include('../../admincp/config/config.php');
//them so luong

if(isset($_GET['cong'])){
    $id_cong = $_GET['cong'];
    if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0){
        foreach($_SESSION['cart'] as $key => $cart_item){
            if($cart_item['id'] == $id_cong){
                
                $_SESSION['cart'][$key]['soluong'] += 1; 
                break;
            }
        }
    }
    header('Location:../../index.php?quanly=giohang');
    exit();
}

// giam so luong
if(isset($_GET['tru'])){
    $id_tru = $_GET['tru'];
    if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0){
        foreach($_SESSION['cart'] as $key => $cart_item){
            if($cart_item['id'] == $id_tru){
                $_SESSION['cart'][$key]['soluong'] -= 1; 
                
                
                if($_SESSION['cart'][$key]['soluong'] <= 0){
                    unset($_SESSION['cart'][$key]);
                    
                    $_SESSION['cart'] = array_values($_SESSION['cart']); 
                }
                break;
            }
        }
    }
    header('Location:../../index.php?quanly=giohang');
    exit();
}

//xoa sanpham
if (isset($_GET['xoa'])) {
    $id_can_xoa = $_GET['xoa'];
    if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
        foreach ($_SESSION['cart'] as $key => $cart_item) {
            if ($cart_item['id'] == $id_can_xoa) { 
                unset($_SESSION['cart'][$key]);                
                $_SESSION['cart'] = array_values($_SESSION['cart']);
                break;
            }
        }
    }

    header('Location: ../../index.php?quanly=giohang');
}
//xoa tat ca
if(isset($_GET['xoatatca'])&&$_GET['xoatatca']==1){
    unset($_SESSION['cart']);
    header('Location:../../index.php?quanly=giohang');
}
//them san pham
if (isset($_POST['themgiohang'])) {
    $id = $_GET['idsanpham'];
    $soluong = 1;
    $sql = "SELECT * FROM sanpham WHERE id_sanpham='$id' LIMIT 1";
    $query = mysqli_query($mysqli, $sql);
    $row = mysqli_fetch_array($query);

    if ($row) {
        $new_product = array(
            'tensanpham' => $row['tensanpham'],
            'id' => $id,
            'soluong' => $soluong,
            'giasp' => $row['giasp'],
            'hinhanh' => $row['hinhanh'],
            'masp' => $row['masp']
        );
        if (isset($_SESSION['cart'])) {
            $found = false;
            foreach ($_SESSION['cart'] as $key => $cart_item) {
                if ($cart_item['id'] == $id) {
                    $_SESSION['cart'][$key]['soluong'] += 1;
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $_SESSION['cart'][] = $new_product;
            }
        } else {
            $_SESSION['cart'] = array($new_product);
        }
    }
    header('Location: ../../index.php?quanly=giohang');
    exit();
}
?>