<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table{
            width: 100%;
        }
        tr,th,td{
            border: 1px solid black;
        }
        a{
            text-decoration: none; 
        }

        .xoa{
            color: red;
        }
    </style>
</head>
<body>
    <a href="index.php?trang=themmoiphim">Thêm mới</a>
    <h1>Danh sách phim</h1>
    <table>
        <tr>
            <th>id</th>
            <th>Tên phim</th>
            <th>Thời lượng</th>
            <th>Năm</th>
            <th>Giới thiệu</th>
            <th>Đạo diễn</th>
            <th>Thể loại</th>
        </tr>
        <?php
            include('connect.php');
            // Lấy danh sách phim, tên đạo diễn và tên thể loại
            $sql = "select 
                        p.id, p.ten_phim, p.thoi_luong,
                        p.nam, p.gioi_thieu, d.ten_dao_dien,
                        GROUP_CONCAT(
                            DISTINCT tl.ten_the_loai
                            ORDER BY tl.ten_the_loai
                            SEPARATOR ', '
                        ) AS danh_sach_the_loai
                    from phim p
                    left join dao_dien d
                        on p.dao_dien_id = d.id
                    left join phim_the_loai ptl
                        on p.id = ptl.phim_id
                    LEFT JOIN the_loai tl 
                        ON ptl.the_loai_id = tl.id    
                    group by
                        p.id,
                        p.ten_phim,
                        p.thoi_luong,
                        p.nam,
                        p.gioi_thieu,
                        p.dao_dien_id,
                        d.ten_dao_dien";
            $ketQua = mysqli_query($conn, $sql);

            if (!$ketQua) {
                die("Lỗi truy vấn: " . mysqli_error($conn));
            }
            
            while($row = mysqli_fetch_assoc($ketQua)){         
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ten_dang_nhap'] ?></td>
            <td><?php echo $row['email'] ?></td>
            <td><?php echo $row['so_dien_thoai'] ?></td>
            <td>
                <a class='capnhat' href='index.php?trang=capnhattaikhoan&id=<?php echo $row['id']?>'>Cập nhật</a>
                <a class='xoa' href='index.php?trang=xoataikhoan&id=<?php echo $row['id']?>'>Xóa</a>
            </td>
        </tr>
        <?php 
             }
        ?>
    </table>
</body>
</html>
