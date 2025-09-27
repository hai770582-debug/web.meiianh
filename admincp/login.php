<?php
    session_start();
    include('config/config.php');

    // 1. Logic Đăng Xuất (Xóa Session)
    if(isset($_GET['dangxuat']) && $_GET['dangxuat']==1){
        unset($_SESSION['dangnhap']);
    }

    // 2. Logic Xử lý Đăng Nhập
    if(isset($_POST['dangnhap'])){
        $taikhoan = $_POST['username'];
        $matkhau = md5($_POST['password']);
        
        // Sửa lỗi: Đã xóa dấu nháy đơn quanh tên bảng 'admin'
        $sql = "SELECT * FROM admin WHERE username='".$taikhoan."' AND password='".$matkhau."' LIMIT 1";
        $row = mysqli_query($mysqli, $sql);
        $count = mysqli_num_rows($row);

        if($count > 0){
            $_SESSION['dangnhap'] = $taikhoan;
            header("Location:index.php"); // Chuyển hướng đến trang Admincp
            exit(); // Dừng thực thi code
        }else{
            // Hiển thị alert bằng JS, sau đó chuyển hướng. 
            // Lưu ý: Việc alert và header() cùng nhau có thể gây lỗi 'headers already sent'.
            // Cách an toàn là dùng Session để lưu thông báo lỗi.
            echo '<script>alert("Tài khoản hoặc Mật khẩu sai");</script>';
            // Chỉ chuyển hướng sau khi hiển thị alert
            echo '<script>window.location.href="login.php";</script>'; 
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Meiianh</title>
    <style type="text/css">
    body{
        background: #f2f2f2;
        display: flex; 
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
    }
    .wrapper-login {
        width: 300px; 
        margin: 0; 
        padding: 20px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); 
    }
    .table_login {
        width: 100%;
        border-collapse: collapse;
        border: none; 
    }
    .table_login tr, .table_login td {
        border: none; 
        padding: 5px 0;
        text-align: left;
    }
    .table_login h3 {
        margin-top: 0;
        color: #4a3c8c;
        font-size: 24px;
        margin-bottom: 20px;
        text-align: center; 
    }
    .table_login input[type="text"], 
    .table_login input[type="password"] {
        width: 95%; 
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        margin-bottom: 10px;
        box-sizing: border-box; 
    }
    input.login-button {
        width: 100%;
        padding: 10px;
        background-color: #ff69b4; 
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        font-weight: bold;
        margin-top: 10px;
        transition: background-color 0.3s ease;
    }
    input.login-button:hover {
        background-color: #ff3399; 
    }
</style>
</head>
<body>
<div class="wrapper-login">
    <form action ="" autocomplete="off" method="POST"> 
        <table class="table_login">
            <tr>
                <td colspan="2" style="text-align: center;"><h3>Đăng nhập Meiianh</h3></td>
            </tr>
            <tr>
                <td>Tài khoản</td>
                <td><input type="text" name="username"></td> </tr>
            <tr>
                <td>Mật khẩu</td>
                <td><input type="password" name="password"></td> </tr>
            <tr>
                <td colspan="2" style="text-align: center;"><input type="submit" name="dangnhap" value="Đăng nhập" class="login-button"></td> 
            </tr>
        </table>
    </form>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</body>
</html>