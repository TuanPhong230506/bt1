<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lời Chào</title>
</head>
<body>
    <form action="loichao.php" method="post">
        <table>

            <h1>Nhập Lời Chào</h1>
                <tr>
                    <td>Họ Tên Bạn:</td>
                    <td><input type="text" name= "name"></td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" value="Gửi">
                    </td>   
                </tr>
        </table>
    </form>
    <?php
    $name = $_POST['name'];
    echo "<h2>Xin Chào Bạn Tên Tôi Là:" . $name . "</h2>";
    ?>
</body>
</html>