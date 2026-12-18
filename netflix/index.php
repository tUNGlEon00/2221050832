<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ - Netflix</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
        include "connect.php";
    ?>
    <!-- Đầu trang -->
    <header>
        <!-- Danh mục -->
        <nav class="danh-muc">
            <ul class="danh-sach-muc">
                <img class="logo" src="./pic/pic_netflix/logo.svg" alt="">
                <li class="muc dang-chon"><a class="lien-ket-muc dang-chon" href="#">Trang chủ</a></li>
                <li class="muc"><a class="lien-ket-muc" href="#">Nhân vật</a></li>
                <li class="muc"><a class="lien-ket-muc" href="#">Series</a></li>
                <li class="muc"><a class="lien-ket-muc" href="#">Phim</a></li>
                <li class="muc"><a class="lien-ket-muc" href="#">Mới & Phổ biến</a></li>
                <li class="muc"><a class="lien-ket-muc" href="#">Netflix của tôi</a></li>
                <li class="muc"><a class="lien-ket-muc" href="#">Duyệt phim theo ngôn ngữ</a></li>
            </ul>

        </nav>
        <div class="chuc-nang">
            <img class="avata" src="./pic/pic_netflix/avt.jpg" alt="">
        </div>

    </header>
   
    <!-- Nội dung chính -->
    <main>
        <?php 
            if(isset($_GET['trang'])){
                switch($_GET['trang']){
                    case "trangchu":
                        include("trangchu.php");
                        break;
                    case "phim":
                        include("phim.php");
                        break;        
                    case "chitietphim":
                        include("chitietphim.php");
                        break; 
                    case "dangxuat":
                        session_destroy();
                        header('location: dangnhap.php');
                        break;
                }
            } else {
                include("trangchu.php");
            }
        ?>
            

    <!-- Chân trang -->
    <footer>
        <div class="muc-lien-quan">
            <p>Mô tả âm thanh</p>
            <p>Việc làm</p>
            <p>Tùy chọn cookie</p> <br>
            <p>1997-2026 Netflix, Inc.</p>
        </div>
        <div class="muc-lien-quan">
            <p>Thẻ quà tặng</p>
            <p>Điều khoản sử dụng</p>
            <p>Thông tin doanh nghiệp</p>
        </div>
        <div class="muc-lien-quan">
            <p>Trung tâm đa phương tiện</p>
            <p>Quyền riêng tư</p>
            <p>Liên hệ với chúng tôi</p>
        </div>
        <div class="muc-lien-quan">
            <p>Quan hệ với nhà đầu tư</p>
            <p>Thông báo pháp lý</p>
        </div>
    </footer>  
</body>
</html>

<!-- lấy dữ liệu từ database vào trang, nối file bằng case và include và if mặc định trang chính là trang chủ, bấm phim hiện thể loại và chi tiết, sử dụng truyền id, xử lí tràn ảnh bằng 2 cách tạo thanh cuộn và đặt max-width hoặc làm thêm nút xem tiếp hiển thị tất cả các phim trong danh mục -->
