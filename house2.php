<?php 
    session_start();
    require 'db.php';

    $stmt = $pdo->query("SELECT * FROM houses WHERE id = 2");
    $house = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("
        SELECT id, image_url
        FROM images
        WHERE house_id = ?
    ");

    $stmt->execute([2]);
    $images = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("
        SELECT *
        FROM peak_periods
        WHERE house_id = ?
        ORDER BY start_month, start_day
    ");

    $stmt->execute([2]);
    $peak_periods = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $months = [
        1 => 'január',
        2 => 'február',
        3 => 'március',
        4 => 'április',
        5 => 'május',
        6 => 'június',
        7 => 'július',
        8 => 'augusztus',
        9 => 'szeptember',
        10 => 'október',
        11 => 'november',
        12 => 'december'
    ];

    $stmt = $pdo->prepare("
        SELECT arrival_date, departure_date, status
        FROM bookings
        WHERE house_id = ?
    ");

    $stmt->execute([2]);

    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $month = isset($_GET['month']) ? (int)$_GET['month'] : date('n');
    $year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');

    $firstDay = mktime(0, 0, 0, $month, 1, $year);
    $daysInMonth = date('t', $firstDay);
    $startDay = date('N', $firstDay); // 1 = hétfő

    
    function booked($date, $bookings)
    {
        foreach ($bookings as $booking) {

            if (
                $booking['status'] !== 'Érvényes Foglalás'
            ) {
                continue;
            }

            if (
                $date >= $booking['arrival_date'] &&
                $date <= $booking['departure_date']
            ) {
                return true;
            }
        }

        return false;
    }

    function imageEditor($field, $house_id, $current_image)
    {
        return '
            <input type="file"
                name="'.$field.'"
                accept="image/*"
                class="form-control mt-2">
        ';
    }

    function showCalendar($year, $month, $bookings)
    {
        $firstDay = mktime(0,0,0,$month,1,$year);

        $daysInMonth = date('t',$firstDay);

        $startDay = date('N',$firstDay);

        echo "
        <table class='table table-bordered table-sm text-center calendar'>

        <tr>
            <th colspan='7'>
                $year. $month.
            </th>
        </tr>

        <tr>
            <th>H</th>
            <th>K</th>
            <th>Sze</th>
            <th>Cs</th>
            <th>P</th>
            <th>Szo</th>
            <th>V</th>
        </tr>
    
        <tr>
        ";

        for($i=1; $i<$startDay; $i++){
            echo "<td></td>";
        }

        $weekday = $startDay;

        for($day=1; $day<=$daysInMonth; $day++){

            $date = sprintf(
                "%04d-%02d-%02d",
                $year,
                $month,
                $day
            );

            $today = date('Y-m-d');

            if($date < $today){

                // MÚLTBELI NAP
                echo "
                <td class='past-day'>
                    $day
                </td>";

            }elseif(booked($date,$bookings)){

                echo "
                <td class='booked-day'>
                    $day
                </td>";

            }else{

                echo "
                <td class='available-day'>

                    <label class='calendar-day'>

                        <input
                        type='checkbox'
                        name='selected_dates[]'
                        value='$date'>

                        <span>
                            $day
                        </span>
                    </label>
                </td>";
            }

            if($weekday==7 && $day!=$daysInMonth){

                echo "</tr><tr>";
                $weekday=1;

            }else{

                $weekday++;
            }
        }

        while($weekday<=7){

            echo "<td></td>";
            $weekday++;
        }

        echo "
        </tr>
        </table>";
    }

    if (
        isset($_SESSION['admin']) &&
        $_SESSION['admin'] === true &&
        isset($_POST['save_content'])
    ) {
        $allowed_images = [
            'title_img',
            'section1_img',
            'section2_img',
            'section3_img'
        ];

        foreach($allowed_images as $field) {

            if(
                isset($_FILES[$field]) &&
                $_FILES[$field]['error'] === 0
            ) {

                $ext = strtolower(
                    pathinfo(
                        $_FILES[$field]['name'],
                        PATHINFO_EXTENSION
                    )
                );

                $allowed_ext = [
                    'jpg',
                    'jpeg',
                    'png',
                    'webp'
                ];

                if(!in_array($ext, $allowed_ext)) {
                    continue;
                }

                $filename = date('Ymd-His')
                    .'-'
                    .$field
                    .'.'
                    .$ext;

                $path = "assets/house".$house['id']."/".$filename;

                move_uploaded_file(
                    $_FILES[$field]['tmp_name'],
                    $path
                );

                $stmt = $pdo->prepare("
                    UPDATE houses
                    SET $field = ?
                    WHERE id = ?
                ");

                $stmt->execute([
                    $path,
                    $house['id']
                ]);
            }
        }

        $sql = "UPDATE houses SET
            title = :title,
            subtitle = :subtitle,
            section1_title = :section1_title,
            section1_text = :section1_text,
            section2_title = :section2_title,
            section2_text = :section2_text,
            facilities_text = :facilities_text,
            standard_price = :standard_price,
            peak_period_price = :peak_period_price,
            once_cleaning_fee = :once_cleaning_fee,
            checkin_checkout_info = :checkin_checkout_info
            WHERE id = :id
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([

            ':title' => $_POST['title'],
            ':subtitle' => $_POST['subtitle'],
            ':section1_title' => $_POST['section1_title'],
            ':section1_text' => $_POST['section1_text'],
            ':section2_title' => $_POST['section2_title'],
            ':section2_text' => $_POST['section2_text'],
            ':facilities_text' => $_POST['facilities_text'],
            ':standard_price' => $_POST['standard_price'],
            ':peak_period_price' => $_POST['peak_period_price'],
            ':once_cleaning_fee' => $_POST['once_cleaning_fee'],
            ':checkin_checkout_info' => $_POST['checkin_checkout_info'],
            ':id' => $house['id']
        ]);

        header("Location: house2.php");
        exit;
    }

    $success = "";

    if (isset($_POST['bookings'])) {

        $phone = trim($_POST['phone'] ?? '');

        if (
            !preg_match('/^\+?[0-9\s().-]+$/', $phone) ||
            !preg_match_all('/[0-9]/', $phone) ||
            preg_match_all('/[0-9]/', $phone) < 7 ||
            preg_match_all('/[0-9]/', $phone) > 15 ||
            (strpos($phone, '+') !== false && strpos($phone, '+') !== 0)
        ) {
            $_SESSION['error'] = 'Kérlek, érvényes telefonszámot adj meg, országhívószámmal együtt!';

            header(
                'Location: house2.php?month=' .
                (int)($_POST['month'] ?? date('n')) .
                '&year=' .
                (int)($_POST['year'] ?? date('Y')) .
                '#foglalas'
            );
            exit;
        }

        $normalizedPhone = preg_replace('/[\s().-]/', '', $phone);

        $email = trim($_POST['email'] ?? '');

        if (
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            !preg_match('/\.[a-zA-Z]{2,}$/', $email)
        ) {
            $_SESSION['error'] = 'Kérlek, érvényes e-mail-címet adj meg, például: nev@gmail.com';

            header(
                'Location: house2.php?month=' .
                (int)($_POST['month'] ?? date('n')) .
                '&year=' .
                (int)($_POST['year'] ?? date('Y')) .
                '#foglalas'
            );
            exit;
        }

        if (
            !isset($_POST['selected_dates']) ||
            count($_POST['selected_dates']) < 2
        ) {

            $_SESSION['error'] = "Foglalási hiba!<br>Legalább két napot ki kell választani!";
            header("Location: house2.php?month=".$_POST['month']."&year=".$_POST['year']."#foglalas");
            exit;
        }

        $selected_dates = $_POST['selected_dates'];

        $start = new DateTime($selected_dates[0]);
        $end = new DateTime(end($selected_dates));

        $interval = $start->diff($end)->days;
        $expected_days = $interval + 1;

        if(count($selected_dates) != $expected_days){

            $_SESSION['error'] = "Foglalási hiba!<br>
            A kiválasztott napoknak folyamatosnak kell lenniük!";

            header("Location: house2.php?month=".$_POST['month']."&year=".$_POST['year']."#foglalas");
            exit;
        }

        sort($selected_dates);

        $arrival_date = $selected_dates[0];
        $departure_date = end($selected_dates);

        $arrival = new DateTime($arrival_date);
        $departure = new DateTime($departure_date);

        $diff = $arrival->diff($departure)->days;

        if ($departure <= $arrival) {

            $_SESSION['error'] = "Foglalási hiba!<br>A távozás nem lehet korábbi vagy azonos az érkezéssel!";
            header("Location: house2.php?month=".$_POST['month']."&year=".$_POST['year']."#foglalas");
            exit;
        }

        if ($diff < 2) {

            $_SESSION['error'] = "Foglalási hiba!<br>Minimum foglalási idő 2 éjszaka!";
            header("Location: house2.php?month=".$_POST['month']."&year=".$_POST['year']."#foglalas");
            exit;
        }

        $_SESSION['booking'] = [
            'house_id' => 2,
            'arrival_date' => $arrival_date,
            'departure_date' => $departure_date,
            'last_name' => $_POST['last_name'],
            'first_name' => $_POST['first_name'],
            'email' => $_POST['email'],
            'phone' => $_POST['phone'],
            'guests' => $_POST['guests'],
            'zip_code' => $_POST['zip_code'],
            'city' => $_POST['city'],
            'street_address' => $_POST['street_address'],
            'message' => $_POST['message']
        ];

        header("Location: summary.php");
        exit;
    }

    if (
        isset($_POST['images']) &&
        isset($_SESSION['admin']) &&
        $_SESSION['admin'] === true
    ) {

        $uploadDir = 'assets/house2/';
        $house_id = 2;

        if (
            isset($_FILES['image']) &&
            $_FILES['image']['error'] === UPLOAD_ERR_OK
        ) {

            $fileName = time() . '_' . basename($_FILES['image']['name']);
            $targetFile = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {

                $stmt = $pdo->prepare("
                    INSERT INTO images (house_id, image_url)
                    VALUES (?, ?)
                ");

                $stmt->execute([
                    $house_id,
                    $targetFile
                ]);

            } else {
                echo "Hiba történt a fájl mentésekor.";
            }

        } else {
            echo "Nem választottál ki képet.";
        }

        header("Location: house2.php");
        exit;
    }

    if (isset($_POST['delete_image']) && isset($_SESSION['admin']) && $_SESSION['admin'] === true) {

        $imageId = (int)$_POST['image_id'];

        $stmt = $pdo->prepare("SELECT image_url FROM images WHERE id = ?");
        $stmt->execute([$imageId]);

        $image = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($image) {

            if (file_exists($image['image_url'])) {
                unlink($image['image_url']);
            }

            $stmt = $pdo->prepare("DELETE FROM images WHERE id = ?");
            $stmt->execute([$imageId]);
        }

        header("Location: " . $_SERVER['REQUEST_URI']);
        exit;
    }
?>

<!DOCTYPE html>
<html lang="hu">
    <head>
        <meta charset="UTF-8">
        <title>Panoráma Liget Vendégház</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>

            body{
                background:#f5f5f5;
            }

            .hero{
                height:500px;
                background-position:center;
                background-size:cover;
                background-repeat:no-repeat;
                position:relative;
                display:flex;
                align-items:center;
                justify-content:center;
                text-align:center;
                color:white;
            }

            .hero::before{
                content:"";
                position:absolute;
                inset:0;
                background:rgba(0,0,0,0.45);
            }

            .hero-content{
                position:relative;
                z-index:2;
            }

            .hero h1{
                font-size:4rem;
                font-weight:bold;
            }

            .hero p{
                font-size:1.2rem;
            }

            .info-section{
                padding:25px 0;
            }

            .info-section img{
                width:100%;
                border-radius:20px;
                object-fit:cover;
                height:350px;
            }

            .info-text{
                display:flex;
                flex-direction:column;
                justify-content:center;
                height:100%;
            }

            .info-text h2{
                font-weight:bold;
                margin-bottom:20px;
            }

            .info-text p{
                color:#666;
                line-height:1.5;
                font-size:1.05rem;
                margin:0 0 4px 0;
            }

            .info-image{
                width:100%;
                aspect-ratio:2/3;
                object-fit:cover;
            }

            .img-box{
                width:100%;
                height:100%;
                aspect-ratio:3/4;
            }

            .img-box img{
                width:100%;
                height:100%;
                object-fit: cover;
                display: block;
            }

            .gallery img{
                width:100%;
                height:300px;
                object-fit:cover;
                border-radius:15px;
                transition:.3s;
            }

            .gallery img:hover{
                transform:scale(1.2);
            }

            .gallery-item{
                position:relative;
            }

            .delete-form{
                position:absolute;
                top:10px;
                right:10px;
                opacity:0;
                transition:opacity .3s;
            }

            .gallery-item:hover .delete-form{
                opacity:1;
            }

            .gallery-item:hover img{
                transform:scale(1.1);
            }

            .booking-card{
                background:white;
                border-radius:25px;
                padding:40px;
            }

            .booking-card h3{
                font-weight:bold;
                margin-bottom:30px;
            }

            .calendar th, .calendar td { 
                width: calc(100% / 7); 
                padding: 0; 
                text-align: center; 
                vertical-align: middle; 
            }

            .calendar td {
                padding: 0 !important;
                height: 45px;
            }

            .calendar .available-day {
                background: linear-gradient(
                    135deg,
                    #eef8f0 0%,
                    #f4faf5 50%,
                    #e3f2e6 100%
                );
            }

            .calendar-day {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 100%;
                height: 45px;
                cursor: pointer;
                margin: 0;
            }

            .calendar-day input[type="checkbox"] {
                display: none;
            }

            .calendar-day span {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 100%;
                height: 100%;
            }

            .calendar-day input[type="checkbox"]:checked + span {
                background: linear-gradient(
                    135deg,
                    #0a492c 0%,
                    #369468 50%,
                    #44c287 100%
                );

                color: white;
                font-weight: bold;

                width: 36px;
                height: 36px;
                border-radius: 50%;

                margin: auto;
            }

            .calendar .booked-day {
                background: linear-gradient(
                    135deg,
                    #b92d3b 0%,
                    #d9535f 50%,
                    #e87881 100%
                );

                color: white;
                font-weight: bold;
            }

            .calendar .past-day {
                background: linear-gradient(
                    135deg,
                    #858585 0%,
                    #a0a0a0 50%,
                    #c2c2c2 100%
                );

                color: white;
                font-weight: bold;
            }

            .calendar { 
                width: 100%; 
                table-layout: fixed; 
                border-collapse: collapse; 
            }

            .popup-error{
                position:fixed;
                top:20px;
                left:50%;
                transform:translate(-50%,0);
                background:#dc3545;
                color:white;
                padding:15px 30px;
                border-radius:12px;
                font-size:18px;
                font-weight:600;
                box-shadow:0 10px 25px rgba(0,0,0,.15);
                z-index:9999;
                animation:
                    fadeIn .3s ease,
                    fadeOut .5s ease 5s forwards;
            }

            @keyframes fadeIn{
                from{
                    opacity:0;
                    transform:translate(-50%,-20px);
                }
                to{
                    opacity:1;
                    transform:translate(-50%,0);
                }
            }

            @keyframes fadeOut{
                from{
                    opacity:1;
                    transform:translate(-50%,0);
                }
                to{
                    opacity:0;
                    transform:translate(-50%,-20px);
                    visibility:hidden;
                }
            }

            footer p{
                margin-bottom:6px;
            }

            .gallery-item {
                position: relative;
                overflow: hidden;
            }

            .gallery-item img {
                width: 100%;
                height: 280px;
                object-fit: cover;
                display: block;

                cursor: pointer;

                transition: transform 0.3s ease;
            }

            .gallery-item img:hover {
                transform: scale(1.03);
            }

            .lightbox {
                display: none;

                position: fixed;

                top: 0;
                left: 0;

                width: 100%;
                height: 100%;

                z-index: 9999;

                background: rgba(0, 0, 0, 0.92);

                justify-content: center;
                align-items: center;
            }

            .lightbox:target {
                display: flex;
            }

            .lightbox img {
                max-width: 85%;
                max-height: 85%;

                width: auto;
                height: auto;

                object-fit: contain;

                border-radius: 5px;
            }

            .lightbox-close {
                position: absolute;

                top: 20px;
                right: 35px;

                color: white;

                font-size: 50px;
                font-weight: 300;

                line-height: 1;

                text-decoration: none;

                z-index: 10001;

                transition: opacity 0.2s ease;
            }

            .lightbox-close:hover {
                color: white;
                opacity: 0.7;
            }

            .lightbox-prev {
                position: absolute;

                left: 25px;
                top: 50%;

                transform: translateY(-50%);

                color: white;

                font-size: 70px;
                font-weight: 200;

                line-height: 1;

                text-decoration: none;

                z-index: 10001;

                padding: 10px;
            }

            .lightbox-prev:hover {
                color: white;
                opacity: 0.7;
            }

            .lightbox-next {
                position: absolute;

                right: 25px;
                top: 50%;

                transform: translateY(-50%);

                color: white;

                font-size: 70px;
                font-weight: 200;

                line-height: 1;

                text-decoration: none;

                z-index: 10001;

                padding: 10px;
            }

            .lightbox-next:hover {
                color: white;
                opacity: 0.7;
            }

            .delete-form {
                margin-top: 8px;
            }

            @media (max-width: 768px) {

                .gallery-item img {
                    height: 220px;
                }

                .lightbox img {
                    max-width: 90%;
                    max-height: 80%;
                }

                .lightbox-prev {
                    left: 5px;
                    font-size: 50px;
                }

                .lightbox-next {
                    right: 5px;
                    font-size: 50px;
                }

                .lightbox-close {
                    top: 10px;
                    right: 15px;
                    font-size: 40px;
                }

            }
            .calendar-legend {
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 25px;
                flex-wrap: wrap;
            }

            .legend-item {
                display: flex;
                align-items: center;
                gap: 7px;
                font-size: 14px;
            }

            .legend-circle {
                width: 22px;
                height: 22px;
                border-radius: 50%;
                display: inline-block;
            }

            .legend-available {
                background: linear-gradient(
                    135deg,
                    #eef8f0 0%,
                    #f4faf5 50%,
                    #e3f2e6 100%
                );
            }

            .legend-selected {
                background: linear-gradient(
                    135deg,
                    #146c43 0%,
                    #198754 50%,
                    #2da66d 100%
                );
            }

            .legend-booked {
                background: linear-gradient(
                    135deg,
                    #b92d3b 0%,
                    #d9535f 50%,
                    #e87881 100%
                );
            }

            .legend-past {
                background: linear-gradient(
                    135deg,
                    #858585 0%,
                    #a0a0a0 50%,
                    #c2c2c2 100%
                );
            }

            .footer-bottom {
                background-color: #fff;
                padding: 14px 0;
                border-top: 1px solid rgba(0, 0, 0, 0.1);
            }

            .footer-links {
                display: flex;
                justify-content: center;
                align-items: center;
                flex-wrap: wrap;
            }

            .footer-links a,
            .footer-links span {
                color: #198754;
                text-decoration: none;
                padding: 0 15px;
                line-height: 1.2;
            }

            .footer-links a:hover {
                text-decoration: underline;
            }

            .footer-links a,
            .footer-links span:not(:first-child) {
                border-left: 1px solid #198754;
            }

            @media (max-width: 576px) {
                .footer-links {
                    flex-direction: column;
                }

                .footer-links a {
                    border-left: none;
                    border-top: 1px solid #198754;
                    width: 100%;
                    text-align: center;
                    padding: 8px 0;
                }

                .footer-links span {
                    padding: 8px 0;
                }
            }
        </style>
    </head>

    <body>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="popup-error">
                <?= $_SESSION['error']; ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <nav class="navbar navbar-expand-lg navbar-dark bg-success">
            <div class="container">
                <a class="navbar-brand fw-bold" href="index.php">Vendégház.hu</a>

                <div class="ms-auto">
                    <?php if(isset($_SESSION['user_id'])): ?>

                        <a class="btn btn-light me-2" href="periods.php">
                            Időszakok
                        </a>
                        
                        <a class="btn btn-light me-2" href="admin.php">
                            Foglalások
                        </a>

                        <a class="btn btn-danger me-2" href="logout.php?back=<?= urlencode($_SERVER['REQUEST_URI']) ?>">
                            Kijelentkezés
                        </a>
                    <?php else: ?>
                    <?php endif; ?>
                    <a class="text-light text-decoration-none me-3" href="info.php#kapcsolat">Kapcsolat</a>
                    <a class="text-light text-decoration-none" href="info.php#aszf">ÁSZF</a>
                </div>
            </div>
        </nav>

        <form method="POST" enctype="multipart/form-data">
            <section class="hero" style="background-image: url(<?= htmlspecialchars($house['title_img']) ?>);">

                <div class="hero-content">
                    <?php if(isset($_SESSION['admin'])): ?>

                        <input
                            type="textarea"
                            name="title"
                            class="form-control mb-3"
                            value="<?= htmlspecialchars($house['title']) ?>"
                        >

                        <input
                            type="textarea"
                            name="subtitle"
                            class="form-control"
                            value="<?= htmlspecialchars($house['subtitle']) ?>"
                        >

                        <?= imageEditor('title_img',$house['id'],$house['title_img']); ?>

                    <?php else: ?>

                        <h1><?= htmlspecialchars($house['title']) ?></h1>
                        <p><?= htmlspecialchars($house['subtitle']) ?></p>

                    <?php endif; ?>
                </div>
            </section>

            <section class="container info-section">

                <div class="row align-items-start g-5">

                    <div class="col-lg-6">

                        <div class="info-text">
                            <?php if(isset($_SESSION['admin'])): ?>

                                <input
                                    type="text"
                                    name="section1_title"
                                    class="form-control mb-3"
                                    value="<?= htmlspecialchars($house['section1_title']) ?>"
                                >

                                <textarea
                                    name="section1_text"
                                    class="form-control"
                                    rows="10"
                                ><?= htmlspecialchars($house['section1_text']) ?></textarea>

                            <?php else: ?>

                                <h2><?= htmlspecialchars($house['section1_title']) ?></h2>
                                <p><?= nl2br(htmlspecialchars($house['section1_text'])) ?></p>

                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <img src="<?= htmlspecialchars($house['section1_img']) ?>">

                            <?php if(isset($_SESSION['admin'])): ?>

                                <?= imageEditor('section1_img',$house['id'],$house['section1_img']); ?>

                            <?php endif; ?>
                    </div>
                </div>
            </section>

            <section class="container info-section">

                <div class="row align-items-start g-5">

                    <div class="col-lg-6">
                        <img src="<?= htmlspecialchars($house['section2_img']) ?>" alt="Vendégház">

                        <?php if(isset($_SESSION['admin'])): ?>
                            <?= imageEditor('section2_img',$house['id'],$house['section2_img']); ?>
                        <?php endif; ?>
                    </div>

                    <div class="col-lg-6">

                        <div class="info-text">
                            <?php if(isset($_SESSION['admin'])): ?>

                                <input
                                    type="text"
                                    name="section2_title"
                                    class="form-control mb-3"
                                    value="<?= htmlspecialchars($house['section2_title']) ?>"
                                >

                                <textarea
                                    name="section2_text"
                                    class="form-control"
                                    rows="12"
                                ><?= htmlspecialchars($house['section2_text']) ?></textarea>

                            <?php else: ?>

                                <h2><?= htmlspecialchars($house['section2_title']) ?></h2>
                                <p><?= nl2br(htmlspecialchars($house['section2_text'])) ?></p>

                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </section>

            <section class="container info-section">

                    <div class="row align-items-start g-5">

                    <div class="col-lg-6">

                        <div class="info-text">
                            <?php if(isset($_SESSION['admin'])): ?>

                                <h2>Felszereltség</h2>
                                <textarea
                                    name="facilities_text"
                                    class="form-control"
                                    rows="16"
                                ><?= htmlspecialchars($house['facilities_text']) ?></textarea>

                            <?php else: ?>

                                <h2>Felszereletség</h2>
                                <p><?= nl2br(htmlspecialchars($house['facilities_text'])) ?></p>

                            <?php endif; ?>
                        </div>
                        <div class="info-text">

                            <h2></h2>

                        <?php if(isset($_SESSION['admin'])): ?>

                                <h2>Foglalási árak</h2>

                                <label class="form-label">Normál időszak (Ft) / éj</label>
                                <input
                                    type="number"
                                    name="standard_price"
                                    class="form-control mb-2"
                                    value="<?= htmlspecialchars($house['standard_price']) ?>"
                                >

                                <label class="form-label">Kiemelt időszak (Ft) / éj</label>
                                <input
                                    type="number"
                                    name="peak_period_price"
                                    class="form-control mb-2"
                                    value="<?= htmlspecialchars($house['peak_period_price']) ?>"
                                >

                                <label class="form-label">Egyszeri takarítás díja (Ft) / foglalás</label>
                                <input
                                    type="number"
                                    name="once_cleaning_fee"
                                    class="form-control mb-2"
                                    value="<?= htmlspecialchars($house['once_cleaning_fee']) ?>"
                                >

                                <label class="form-label">Check-in / Check-out</label>
                                <textarea
                                    name="checkin_checkout_info"
                                    class="form-control"
                                    rows="8"
                                ><?= htmlspecialchars($house['checkin_checkout_info']) ?></textarea>

                            <?php else: ?>

                                <h2>Foglalási árak</h2>

                                <p>Normál időszak: <?= number_format($house['standard_price'], 0, ',', ' ') ?> Ft / éj</p>
                                <p>Kiemelt időszak: <?= number_format($house['peak_period_price'], 0, ',', ' ') ?> Ft / éj</p>
                                <p>Egyszeri takarítás díja: <?= number_format($house['once_cleaning_fee'], 0, ',', ' ') ?> Ft / foglalás</p>
                                <br>
                                <p><?= nl2br(htmlspecialchars($house['checkin_checkout_info'])) ?></p>

                            <?php endif; ?>
                        </div>  
                    </div>

                    <div class="col-lg-6">
                        <div class="img-box">
                            
                            <img src="<?= htmlspecialchars($house['section3_img']) ?>" alt="Vendégház">

                            <?php if(isset($_SESSION['admin'])): ?>
                                <?= imageEditor('section3_img',$house['id'],$house['section3_img']); ?>
                            <?php endif; ?>
                        </div>
                    </div> 
                </div>
            </section>

            <section class="container info-section">

                <div class="row align-items-start g-5">

                    <div class="col-lg-6">

                        <div class="info-text">

                            <?php if(count($peak_periods) > 0): ?>

                                <h5 class="fw-bold">
                                    Kiemelt időszakok:
                                </h5>

                                <?php foreach($peak_periods as $period): ?>

                                    <p>
                                        <?= $months[$period['start_month']] ?>
                                        <?= $period['start_day'] ?>.
                                        -
                                        <?= $months[$period['end_month']] ?>
                                        <?= $period['end_day'] ?>.
                                    </p>

                                <?php endforeach; ?>

                            <?php endif; ?>
                            
                            <br>
                            <p>
                                Ha a foglalás időtartama legalább egy napig érinti a kiemelt időszakot, akkor a teljes foglalási időszakra a kiemelt időszak ára érvényes.
                            </p>

                        </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="info-text">

                            <h5 class="fw-bold">
                                Foglalás lemondása:
                            </h5>

                            <p>
                                A foglalás az érkezést megelőző 7. napig díjmentesen lemondható. Az ezt követő lemondásokra lemondási díj vonatkozik. A részletes információkat a Lemondási feltételek menüpontban találja.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <?php if(isset($_SESSION['admin'])): ?>

                <div class="text-center my-4">
                    <button type="submit" name="save_content" class="btn btn-warning btn-lg">
                        Mentés
                    </button>
                </div>
            <?php endif; ?>
        </form>

        <section id="galeria" class="container-fluid py-5">

            <div class="row g-3 gallery px-3">

                <?php foreach ($images as $index => $img): ?>

                    <div class="col-lg-4 col-md-6">

                        <div class="gallery-item">

                            <a href="#image-<?= $index ?>">
                                <img 
                                    id="thumb-<?= $index ?>"
                                    src="<?= htmlspecialchars($img['image_url']) ?>" 
                                    class="img-fluid rounded"
                                    alt="House image"
                                >
                            </a>

                            <?php if (isset($_SESSION['admin']) && $_SESSION['admin'] === true): ?>

                                <form method="POST" class="delete-form">

                                    <input 
                                        type="hidden" 
                                        name="image_id" 
                                        value="<?= $img['id'] ?>"
                                    >

                                    <button 
                                        type="submit" 
                                        name="delete_image" 
                                        class="btn btn-danger"
                                    >
                                        Törlés
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if (isset($_SESSION['admin']) && $_SESSION['admin'] === true): ?>

                    <div class="col-12">

                        <form 
                            method="POST" 
                            enctype="multipart/form-data" 
                            class="mt-2"
                        >

                            <input 
                                type="file" 
                                name="image" 
                                accept="image/*"
                                class="form-control"
                            >

                            <button 
                                type="submit" 
                                name="images" 
                                class="btn btn-primary mt-2"
                            >
                                Kép feltöltése
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <?php foreach ($images as $index => $img): ?>

            <div 
                id="image-<?= $index ?>" 
                class="lightbox"
            >

                <a 
                    href="#house.php#galeria" 
                    class="lightbox-close"
                    aria-label="Bezárás"
                >
                    ×
                </a>

                <img 
                    src="<?= htmlspecialchars($img['image_url']) ?>" 
                    alt="House image"
                >

                <?php if ($index > 0): ?>

                    <a 
                        href="#image-<?= $index - 1 ?>" 
                        class="lightbox-prev"
                        aria-label="Előző kép"
                    >
                        ‹
                    </a>
                <?php endif; ?>

                <?php if ($index < count($images) - 1): ?>

                    <a 
                        href="#image-<?= $index + 1 ?>" 
                        class="lightbox-next"
                        aria-label="Következő kép"
                    >
                        ›
                    </a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <?php foreach ($images as $index => $img): ?>

            <div id="image-<?= $index ?>" class="lightbox">

                <a href="#" class="lightbox-close">×</a>

                <img 
                    src="<?= htmlspecialchars($img['image_url']) ?>" 
                    alt="House image"
                >

                <?php if ($index > 0): ?>
                    <a 
                        href="#image-<?= $index - 1 ?>" 
                        class="lightbox-prev"
                    >
                        ‹
                    </a>
                <?php endif; ?>

                <?php if ($index < count($images) - 1): ?>
                    <a 
                        href="#image-<?= $index + 1 ?>" 
                        class="lightbox-next"
                    >
                        ›
                    </a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <section class="container py-5">

            <div class="booking-card shadow-lg">

                <h3>Foglaljon pár lépésben online</h3>

                <form method="POST" id="foglalas">

                    <div class="row g-4">

                        <div class="col-md-6">
                            <label class="form-label">Vezetéknév</label>
                            <input type="text" name="last_name" class="form-control" placeholder="Vezetéknév" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Keresztnév</label>
                            <input type="text" name="first_name" class="form-control" placeholder="keresztnév" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Telefonszám</label>
                            <input type="text" name="phone" class="form-control" placeholder="+36 30 123 4567" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email cím</label>
                            <input type="email" name="email" class="form-control" placeholder="email@email.hu" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Irányítószám</label>
                            <input type="text" name="zip_code" class="form-control" placeholder="Irányítószám" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Város</label>
                            <input type="text" name="city" class="form-control" placeholder="Város" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Utca, házszám</label>
                            <input type="text" name="street_address" class="form-control" placeholder="Utca, házszám" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Vendégek száma</label>
                            <input type="number" name="guests" class="form-control" placeholder="Vendégek száma" min="1" max="8" required>
                        </div>

                        <div class="col-12">
                            <?php
                                $prevMonth = $month - 1;
                                $prevYear = $year;

                                if ($prevMonth == 0) {
                                    $prevMonth = 12;
                                    $prevYear--;
                                }

                                $nextMonth = $month + 1;
                                $nextYear = $year;

                                if ($nextMonth == 13) {
                                    $nextMonth = 1;
                                    $nextYear++;
                                }
                            ?>
                            <input type="hidden" name="month" value="<?= $month ?>">
                            <input type="hidden" name="year" value="<?= $year ?>">
                            <div class="mb-3 text-center">

                                <a class="btn btn-success"
                                href="?month=<?= $prevMonth ?>&year=<?= $prevYear ?>#foglalas">
                                ← Előző
                                </a>

                                <strong class="mx-3">
                                    <?= $year ?>. <?= $month ?>.
                                </strong>

                                <a class="btn btn-success"
                                href="?month=<?= $nextMonth ?>&year=<?= $nextYear ?>#foglalas">
                                Következő →
                                </a>
                            </div>

                            <div class="d-flex justify-content-center gap-4">
                                <?php
                                    showCalendar(
                                        $year,
                                        $month,
                                        $bookings
                                    );

                                    $secondMonth = $month + 1;
                                    $secondYear = $year;

                                    if($secondMonth == 13){
                                        $secondMonth = 1;
                                        $secondYear++;
                                    }

                                    showCalendar(
                                        $secondYear,
                                        $secondMonth,
                                        $bookings
                                    );
                                ?>
                            </div>
                            <div class="calendar-legend mt-3">

                                <div class="legend-item">
                                    <span class="legend-circle legend-available"></span>
                                    <span>Szabad</span>
                                </div>

                                <div class="legend-item">
                                    <span class="legend-circle legend-selected"></span>
                                    <span>Kiválasztott</span>
                                </div>

                                <div class="legend-item">
                                    <span class="legend-circle legend-booked"></span>
                                    <span>Foglalt</span>
                                </div>

                                <div class="legend-item">
                                    <span class="legend-circle legend-past"></span>
                                    <span>Elmúlt</span>
                                </div>

                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Megjegyzés</label>
                            <textarea name="message" class="form-control" rows="2" placeholder="Megjegyzés"></textarea>
                        </div>

                        <div class="col-12">
                            <button type="submit" name="bookings" class="btn btn-success btn-lg px-5">
                                Foglalás
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        <footer class="bg-success text-white mt-5 py-4">
            <div class="container">
                <div class="row">

                    <div class="col-md-4">
                        <p>
                            Látogasson el hozzánk és töltődjön fel<br>
                            vendégházaink bármelyikében!
                        </p>
                        <br>

                        <p>
                            <!-- Facebook -->
                            <a style="color:white; text-decoration:none; margin-right:15px;">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M14 8h3V4h-3c-2.8 0-5 2.2-5 5v2H6v4h3v5h4v-5h3l1-4h-4V9c0-.6.4-1 1-1z"/>
                                </svg>
                            </a>

                            <!-- Instagram -->
                            <a style="color:white; text-decoration:none;">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="3" width="18" height="18" rx="5"/>
                                    <circle cx="12" cy="12" r="4"/>
                                    <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
                                </svg>
                            </a>
                        </p>
                    </div>

                    <div class="col-md-2" style="margin-left:-30px;">
                        <a class="text-light text-decoration-none d-block" href="info.php#rolunk">Rólunk</a>
                        <a class="text-light text-decoration-none d-block" href="info.php#impresszum">Impresszum</a>
                        <a class="text-light text-decoration-none d-block" href="info.php#aszf">Ászf</a>
                        <a class="text-light text-decoration-none d-block" href="info.php#adatkezeles">Adatkezelési tájékoztató</a>
                    </div>

                    <div class="col-md-3">
                        <p>✉️ E-mail: info@vendeghaz.hu</p>
                        <p>📞 Telefon: +36 30 123 4567</p>
                    </div>

                    <div class="col-md-3">
                        <p>🏠 Erdei Nyugalom Vendégház</p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 3235 Mátraszentimre, Vendégáz utca 1.</p>
                        <p>🏠 Panoráma Liget Vendégház</p>
                        <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 3235 Balatonfenyves, Vendégáz utca 2.</p>
                    </div>

                    <br>

                    <div class="row justify-content-center">

                        <div class="col-md-5 mt-3">
                            <iframe
                                src="https://www.google.com/maps?q=Mátraszentimre&output=embed"
                                width="100%"
                                height="300"
                                style="border:0; border-radius:8px;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>

                        <div class="col-md-5 mt-3">
                            <iframe
                                src="https://www.google.com/maps?q=Balatonfenyves&output=embed"
                                width="100%"
                                height="300"
                                style="border:0; border-radius:8px;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <div class="footer-bottom">
            <div class="container">
                <div class="footer-links">
                    <span>Copyright © <?php echo date('Y'); ?> Vendégház.hu</span>
                    <a href="booking_cancel.php">Lemondás</a>
                    <a href="info.php#lemondas">Lemondási feltételek</a>
                    <a href="login.php">Fiókom</a>
                    <span>Publikáta: Molnár WebDesign</span>
                </div>
            </div>
        </div>
    </body>
</html>