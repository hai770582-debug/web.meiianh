

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admincp</title>
        <link rel="stylesheet" type="text/css" href="../css/styleadmincp.css">
        <link rel="stylesheet" type="text/css" href="css/style.css">

<body>
    <p style="text-align: right; margin-right: 15px;">
        <a href="login.php?dangxuat=1" style="color: red; text-decoration: none;">Đăng Xuất</a>
    </p>
    <h3 class=titel_admin> Welcom to MeiiAnhh</h3>
    <div class="wrapper">
    <?php
        // Đảm bảo tất cả các file này không có output nào trước session_start()
        include("config/config.php"); 
        include("modules/header.php");
        include("modules/menu.php");
        include("modules/main.php");
        include("modules/footer.php");
    ?>
    </div>
</body>
</html>