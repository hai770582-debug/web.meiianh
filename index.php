<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../css/styleadmincp.css">
    <title>Web Meii Anh</title>
</head>
<body>
    <div class="wrapper">
        <?php
        // Đảm bảo file config/config.php có thể truy cập được
        include("admincp/config/config.php"); 
        
        // Header và Menu
        include("pages/header.php");
        include("pages/menu.php");
        
        // MAIN CONTENT: File này phải chứa <div id="main">, <div class="sidebar">, <div class="maincontent"> và <div class="clear">
        include("pages/main.php");
        
        // FOOTER: File này phải chứa <div class="footer">
        include("pages/footer.php");

        ?>
    </div>    
</body>
</html>