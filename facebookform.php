<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Đăng Ký</title>
    <link rel="stylesheet" href="css/facebook.css">
</head>
<body>
    <div class="container">
    <div class="left">
        <h1>facebook</h1>
        <p>Facebook giúp bạn kết nối và chia sẻ với mọi người trong cuộc sống của bạn.</p>
    </div>

    <div class="form-box">
        <h2>Đăng ký</h2>
        <p class="sub">Nhanh chóng và dễ dàng.</p>

        <form method ="post">
            <div class="name">
                <input type="text" name= "ho" placeholder="Họ">
                <input type="text" name= "ten" placeholder="Tên">
            </div>

            <input type="text" name = "contact" placeholder="Số di động hoặc email">
            <input type="password" name = "password" placeholder="Mật khẩu">

            <label>Ngày sinh</label>
            <div class="birthday">
                <select name="day">
                     <option value="">Ngày</option>
                        <?php
                            for ($i = 1; $i <= 31; $i++) {
                                echo "<option value='$i'>$i</option>";
                            }
                        ?>
                </select>
                <select name= "month">
                    <option value="">Tháng</option>
                    <?php
                        for ($i = 1; $i <= 12; $i++) {
                            echo "<option value='$i'>Tháng $i</option>";
                        }
                    ?>
                </select>
                <select name= "year">
                    <option value="">Năm</option>
                    <?php
                        for ($i = date("Y"); $i >= 1900; $i--) {
                            echo "<option value='$i'>$i</option>";
                        }
                    ?>
                </select>
            </div>

            <label>Giới tính</label>
                <div class="gender">
                    <label class="gender-item">
                        <span>Nữ</span>
                        <input type="radio" name="gender" value="Nữ">
                    </label>

                    <label class="gender-item">
                        <span>Nam</span>
                        <input type="radio" name="gender" value="Nam">
                    </label>

                    <label class="gender-item">
                        <span>Không Công Khai</span>
                        <input type="radio" name="gender" value="Không Công Khai">
                    </label>
                </div>

            <p class="note">
                Bằng cách nhấp vào Đăng ký, bạn đồng ý với Điều khoản, 
                Chính sách dữ liệu và Chính sách cookie của chúng tôi.
                Bạn có thể nhận được thông báo của chúng tôi qua SMS và hủy nhận 
                bất cứ lúc nào
            </p>

            <button type="submit" name = "submit">Đăng ký</button>
        </form>
        <?php
            if (isset($_POST['submit'])) {
                echo "<div style='margin-top:20px; background:#eef; padding:10px;'>";
                echo "<h3>Dữ liệu bạn đã nhập:</h3>";

                echo "Họ: " . ($_POST['ho'] ?? '') . "<br>";
                echo "Tên: " . ($_POST['ten'] ?? '') . "<br>";
                echo "Liên hệ: " . ($_POST['contact'] ?? '') . "<br>";
                echo "Mật khẩu: " . ($_POST['password'] ?? '') . "<br>";

                echo "Ngày sinh: " 
                    . ($_POST['day'] ?? '') . " / "
                    . ($_POST['month'] ?? '') . " / "
                    . ($_POST['year'] ?? '') . "<br>";

                echo "Giới tính: " . ($_POST['gender'] ?? 'Chưa chọn');

                echo "</div>";
            }
        ?>

    </div>
</div>
</body>
</html>