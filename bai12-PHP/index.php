<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    // Code PHP viết ở đây

    // In ra màn hình dùng echo
    echo "Hello world!!! <br>";

    // Biến $
    $hoTen = 'DonaldTrum';
    $tuoi = '52';

    // Nối chuỗi .
    echo $hoTen . ' ' . $tuoi . ' ' . "tuổi";
    echo '<br>';


    $a = 10;
    $b = 5;
    // + - * / %
    $ketQua = $a + $b;
    echo $ketQua;
    echo '<br>';

    // += -= *= /= %=
    $a += $b;
    echo $a;
    echo '<br>';

    // if-else, elif
    $diem = 10;
    if($diem < 4){
        echo 'F';
    }
    elseif($diem >= 4 && $diem < 5) {
        echo 'D';
    }
    elseif($diem >= 5 && $diem < 7) {
        echo 'C';
    }
    elseif($diem >= 7 && $diem < 8) {
        echo 'B';
    }
    else {
        echo 'A';
    }

    echo '<br>';

    // switch - case
    $color = "red";

    switch($color){
        case "red":
            echo '<br>';
            echo 'IS RED';
            break;
        case "blue":
            echo '<br>';
            echo 'IS BLUE';
            break;
        default:
            echo '<br>';
            echo 'no color';
            break;        
    }

    // for
    for ($i = 0; $i < 100; $i++){
        echo $i . '<br>';
    }

    /// vndtech
    echo 'cookie và session
    giúp trang web ghi nhớ ai là người dùng web trước đây <br>
    khi đăng nhập thì chỉ cần ghi id là trình duyệt tự hiện ra mật khẩu <br>
    cookie là 1 mẩu tin nhỏ <br> session';
    echo '<br> session lưu ở server còn cookie lưu ở trình duyệt máy mình <br>
    kiểu như 2 công nghệ trên tạo ra 2 cái nhãn dán để nhận diện bạn <br>';
    
    echo 'session chứa thông tin rất quan trọng <br>
    cookie chứa thông tin ít quan trọng hơn';

   




    ?>
    
</body>
</html>