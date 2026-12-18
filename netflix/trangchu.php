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
        <div class="banner">
            <img class="banner-img" src="./pic/pic_netflix/banner.jpg" alt="">
        </div>
        <?php
            $sql = "select * from the_loai";
            $ketQua = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($ketQua)){

        ?>
                <div class="the-loai">
                    <div class="ten-the-loai">
                        <h3><?php echo $row['ten_the_loai'] ?></h3>
                    </div>
                    <div class="danh-sach-phim">
                        <?php
                            $theLoaiId = $row['id'];
                            $sqlPhim = "select p.*, dd.ten_dao_dien, tl.ten_the_loai from phim p 
                            join dao_dien dd on p.dao_dien_id = dd.id
                            join phim_the_loai ptl on p.id = ptl.phim_id
                            join the_loai tl on ptl.the_loai_id = tl.id where tl.id = $theLoaiId";
                            $ketQuaPhim = mysqli_query($conn, $sqlPhim);
                            while($rowPhim = mysqli_fetch_assoc($ketQuaPhim)){
                         ?>
                        <div class="phim">
                            <p><?php echo $rowPhim['ten_phim'] ?></p>
                            <a href="index.php?trang=chitietphim&id=<?php echo $rowPhim['id']; ?>"> 
                                <img src="../bai13/<?php echo $rowPhim['poster'] ?>" alt="">
                            </a>
                        </div>
                        
                        <?php }?>
                    </div>
                </div>    
        <?php } ?>

            <div class="ten-the-loai">
                <h3>Nhân vật</h3>
            </div>
            <div class="danh-sach-stickers">
                <div class="stickers">
                    <img src="./pic/stickers.png" alt="">
                </div>
                 <div class="stickers">
                    <img src="./pic/stickers.png" alt="">
                </div>
                 <div class="stickers">
                    <img src="./pic/stickers.png" alt="">
                </div>
                 <div class="stickers">
                    <img src="./pic/stickers.png" alt="">
                </div>
                 <div class="stickers">
                    <img src="./pic/stickers.png" alt="">
                </div>
                 <div class="stickers">
                    <img src="./pic/stickers.png" alt="">
                </div>
                 <div class="stickers">
                    <img src="./pic/stickers.png" alt="">
                </div>
            </div>
        </div>      
    </main>
    <script src="script.js"></script>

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


