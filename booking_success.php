<?php

    session_start();
    require 'db.php';

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';

    if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
        die('Érvénytelen foglalás.');
    }

    $booking_id = (int) $_GET['id'];

    $stmt = $pdo->prepare("
        SELECT
            id,
            confirmation_email_sent,
            house_id,
            arrival_date,
            departure_date,
            last_name,
            first_name,
            email,
            phone,
            guests,
            zip_code,
            city,
            street_address,
            total_price,
            payment_method,
            message
        FROM bookings
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->execute([$booking_id]);

    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$booking) {
        die('A foglalás nem található.');
    }

    $stmt = $pdo->prepare("
        SELECT title
        FROM houses
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->execute([$booking['house_id']]);
    $house = $stmt->fetch(PDO::FETCH_ASSOC);
    $house_name = $house ? $house['title'] : 'Vendégház';

    if ($booking['payment_method'] === 'Fizetésre vár') {

        $payment_info = '

        <h3
            style="
                margin:0 0 12px 0;
                font-size:18px;
                color:#222222;
            "
        >
            💵 Fizetési mód
        </h3>

        <div
            style="
                background:#f0f8f4;
                border-left:4px solid #198754;
                padding:18px 20px;
                margin-bottom:25px;
                border-radius:6px;
                line-height:1.6;
                color:#555555;
            "
        >
            <strong>Fizetési mód: készpénzes fizetés</strong>
            <br><br>
            A foglalás ellenértékét érkezéskor, helyben készpénzben, vagy bankártyával
            tudja kiegyenlíteni.
        </div>
        ';

    } elseif ($booking['payment_method'] === 'Utalásra vár') {

        $payment_info = '

        <h3
            style="
                margin:0 0 12px 0;
                font-size:18px;
                color:#222222;
            "
        >
            🏦 Fizetési mód
        </h3>

        <div
            style="
                background:#f0f8f4;
                border-left:4px solid #198754;
                padding:18px 20px;
                margin-bottom:25px;
                border-radius:6px;
                line-height:1.6;
                color:#555555;
            "
        >

            <strong>Fizetési mód: banki átutalás</strong>

            <br><br>

            Kérjük, a foglalás végösszegét az alábbi bankszámlára
            szíveskedjen átutalni:

            <br><br>

            <strong>Cégnév:</strong> Vendégház Kft.<br>
            <strong>Bankszámlaszám:</strong> 12345678-12345678-12345678<br>
            <strong>Bank:</strong> Példabank Zrt.<br>
            <strong>Közlemény:</strong> Foglalás #' . htmlspecialchars($booking['id']) . '

            <br><br>

            <strong>Átutalandó összeg:</strong>
            ' . number_format($booking['total_price'], 0, ',', ' ') . ' Ft

            <br><br>

            Kérjük, hogy az átutalást legkésőbb a foglalás napját követő 7. munkanapig teljesítse.
            Fizetés hiányában a foglalás az adminisztrátor által törlésre kerül.

            <br><br>

            Kérjük, az átutalás közleményében minden esetben tüntesse fel
            a foglalási azonosítót.
        </div>
        ';

    } else {

        $payment_info = '';
    }

    $email_html = ' 
    <!DOCTYPE html>
    <html lang="hu">

        <head>
            <meta charset="UTF-8">

            <meta
                name="viewport"
                content="width=device-width, initial-scale=1.0"
            >

            <title>Foglalás visszaigazolása</title>
        </head>

        <body style="
            margin:0;
            padding:0;
            background:#f3f5f7;
            font-family:Arial, Helvetica, sans-serif;
            color:#333333;
        ">

            <table
                width="100%"
                cellpadding="0"
                cellspacing="0"
                border="0"
                style="
                    background:#f3f5f7;
                    padding:30px 10px;
                "
                >

                <tr>

                    <td align="center">

                        <!-- FŐ KÁRTYA -->
                        <table
                            width="650"
                            cellpadding="0"
                            cellspacing="0"
                            border="0"
                            style="
                                max-width:650px;
                                width:100%;
                                background:#ffffff;
                                border-radius:16px;
                                overflow:hidden;
                                box-shadow:0 5px 20px rgba(0,0,0,0.08);
                            "
                        >

                            <!-- FEJLÉC -->
                            <tr>

                                <td
                                    style="
                                        background:#198754;
                                        padding:35px 30px;
                                        text-align:center;
                                        color:#ffffff;
                                    "
                                >

                                    <div
                                        style="
                                            font-size:30px;
                                            font-weight:bold;
                                            margin-bottom:8px;
                                        "
                                    >
                                        Vendégház.hu
                                    </div>

                                    <div
                                        style="
                                            font-size:18px;
                                            opacity:0.95;
                                        "
                                    >
                                        Foglalás visszaigazolása
                                    </div>
                                </td>
                            </tr>

                            <!-- TARTALOM -->
                            <tr>

                                <td style="padding:35px 30px;">

                                    <h2
                                        style="
                                            margin:0 0 15px 0;
                                            font-size:24px;
                                            color:#222222;
                                        "
                                    >

                                        Kedves
                                        ' . htmlspecialchars($booking['last_name']) . ' '
                                        . htmlspecialchars($booking['first_name']) . '!

                                    </h2>


                                    <p
                                        style="
                                            font-size:16px;
                                            line-height:1.6;
                                            margin:0 0 25px 0;
                                            color:#555555;
                                        "
                                    >

                                        Köszönjük, hogy minket választott!
                                        Az alábbiakban megtalálja foglalásának részleteit.

                                    </p>


                                    <!-- FOGLALÁSI AZONOSÍTÓ -->

                                    <table
                                        width="100%"
                                        cellpadding="0"
                                        cellspacing="0"
                                        border="0"
                                        style="
                                            background:#f0f8f4;
                                            border-radius:12px;
                                            margin-bottom:25px;
                                        "
                                    >

                                        <tr>

                                            <td
                                                style="
                                                    padding:20px;
                                                    text-align:center;
                                                "
                                            >

                                                <div
                                                    style="
                                                        font-size:13px;
                                                        color:#777777;
                                                        margin-bottom:5px;
                                                    "
                                                >
                                                    FOGLALÁSI AZONOSÍTÓ
                                                </div>

                                                <div
                                                    style="
                                                        font-size:24px;
                                                        font-weight:bold;
                                                        color:#198754;
                                                    "
                                                >
                                                    #' . htmlspecialchars($booking['id']) . '
                                                </div>
                                            </td>
                                        </tr>
                                    </table>

                                    <!-- SZÁLLÁS -->
                                    <h3
                                        style="
                                            margin:0 0 12px 0;
                                            font-size:18px;
                                            color:#222222;
                                        "
                                    >
                                        🏡 Szállás adatai
                                    </h3>


                                    <table
                                        width="100%"
                                        cellpadding="0"
                                        cellspacing="0"
                                        border="0"
                                        style="
                                            border:1px solid #e5e5e5;
                                            border-radius:10px;
                                            margin-bottom:25px;
                                        "
                                    >

                                        <tr>

                                            <td
                                                style="
                                                    padding:16px 18px;
                                                    border-bottom:1px solid #eeeeee;
                                                    color:#777777;
                                                "
                                            >
                                                Szállás
                                            </td>

                                            <td
                                                style="
                                                    padding:16px 18px;
                                                    border-bottom:1px solid #eeeeee;
                                                    text-align:right;
                                                    font-weight:bold;
                                                "
                                            >
                                                ' . htmlspecialchars($house_name) . '
                                            </td>
                                        </tr>

                                        <tr>

                                            <td
                                                style="
                                                    padding:16px 18px;
                                                    border-bottom:1px solid #eeeeee;
                                                    color:#777777;
                                                "
                                            >
                                                Érkezés
                                            </td>

                                            <td
                                                style="
                                                    padding:16px 18px;
                                                    border-bottom:1px solid #eeeeee;
                                                    text-align:right;
                                                    font-weight:bold;
                                                "
                                            >
                                                ' . htmlspecialchars($booking['arrival_date']) . '
                                            </td>
                                        </tr>

                                        <tr>

                                            <td
                                                style="
                                                    padding:16px 18px;
                                                    border-bottom:1px solid #eeeeee;
                                                    color:#777777;
                                                "
                                            >
                                                Távozás
                                            </td>

                                            <td
                                                style="
                                                    padding:16px 18px;
                                                    border-bottom:1px solid #eeeeee;
                                                    text-align:right;
                                                    font-weight:bold;
                                                "
                                            >
                                                ' . htmlspecialchars($booking['departure_date']) . '
                                            </td>
                                        </tr>

                                        <tr> 
                                            <td 
                                                style=" padding:16px 18px; 
                                                border-bottom:1px solid #eeeeee; 
                                                color:#777777; " 
                                            > 
                                                Éjszakák száma 
                                            </td> 

                                            <td 
                                                style=" padding:16px 18px; 
                                                    border-bottom:1px solid #eeeeee; 
                                                    text-align:right; 
                                                    font-weight:bold; 
                                                " 
                                            > 
                                                ' . ( (new DateTime($booking['arrival_date'])) ->diff(new DateTime($booking['departure_date'])) ->days ) . ' éjszaka 
                                            </td> 
                                        </tr>


                                        <tr>

                                            <td
                                                style="
                                                    padding:16px 18px;
                                                    color:#777777;
                                                "
                                            >
                                                Vendégek
                                            </td>

                                            <td
                                                style="
                                                    padding:16px 18px;
                                                    text-align:right;
                                                    font-weight:bold;
                                                "
                                            >
                                                ' . htmlspecialchars($booking['guests']) . ' fő
                                            </td>
                                        </tr>
                                    </table>

                                    <!-- KAPCSOLATTARTÁSI ADATOK -->
                                    <h3
                                        style="
                                            margin:0 0 12px 0;
                                            font-size:18px;
                                            color:#222222;
                                        "
                                    >
                                        👤 Kapcsolattartási adatok
                                    </h3>

                                    <table
                                        width="100%"
                                        cellpadding="0"
                                        cellspacing="0"
                                        border="0"
                                        style="
                                            border:1px solid #e5e5e5;
                                            border-radius:10px;
                                            margin-bottom:25px;
                                        "
                                    >

                                        <tr>

                                            <td
                                                style="
                                                    padding:14px 18px;
                                                    border-bottom:1px solid #eeeeee;
                                                    color:#777777;
                                                "
                                            >
                                                Név
                                            </td>

                                            <td
                                                style="
                                                    padding:14px 18px;
                                                    border-bottom:1px solid #eeeeee;
                                                    text-align:right;
                                                "
                                            >
                                                ' . htmlspecialchars($booking['last_name']) . ' '
                                                . htmlspecialchars($booking['first_name']) . '
                                            </td>
                                        </tr>

                                        <tr>

                                            <td
                                                style="
                                                    padding:14px 18px;
                                                    border-bottom:1px solid #eeeeee;
                                                    color:#777777;
                                                "
                                            >
                                                Telefon
                                            </td>

                                            <td
                                                style="
                                                    padding:14px 18px;
                                                    border-bottom:1px solid #eeeeee;
                                                    text-align:right;
                                                "
                                            >
                                                ' . htmlspecialchars($booking['phone']) . '
                                            </td>
                                        </tr>

                                        <tr>

                                            <td
                                                style="
                                                    padding:14px 18px;
                                                    border-bottom:1px solid #eeeeee;
                                                    color:#777777;
                                                "
                                            >
                                                Email
                                            </td>

                                            <td
                                                style="
                                                    padding:14px 18px;
                                                    border-bottom:1px solid #eeeeee;
                                                    text-align:right;
                                                "
                                            >
                                                ' . htmlspecialchars($booking['email']) . '
                                            </td>
                                        </tr>

                                        <tr>

                                            <td
                                                style="
                                                    padding:14px 18px;
                                                    color:#777777;
                                                "
                                            >
                                                Cím
                                            </td>

                                            <td
                                                style="
                                                    padding:14px 18px;
                                                    text-align:right;
                                                "
                                            >
                                                ' . htmlspecialchars($booking['zip_code']) . ' '
                                                . htmlspecialchars($booking['city']) . '<br>'
                                                . htmlspecialchars($booking['street_address']) . '
                                            </td>
                                        </tr>
                                    </table>';

                                    if (!empty($booking['message'])) {

                                        $email_html .= '
                                            <h3
                                                style="
                                                    margin:0 0 12px 0;
                                                    font-size:18px;
                                                    color:#222222;
                                                "
                                            >
                                                💬 Megjegyzés
                                            </h3>

                                            <div
                                                style="
                                                    background:#f8f9fa;
                                                    border-left:4px solid #198754;
                                                    padding:16px 18px;
                                                    margin-bottom:25px;
                                                    border-radius:6px;
                                                    line-height:1.6;
                                                    color:#555555;
                                                "
                                            >
                                                ' . nl2br(htmlspecialchars($booking['message'])) . '
                                            </div>
                                        ';
                                    }

                                    $email_html .= $payment_info;

                                    $email_html .= '

                                    <!-- ÖSSZEG -->
                                    <table
                                        width="100%"
                                        cellpadding="0"
                                        cellspacing="0"
                                        border="0"
                                        style="
                                            background:#198754;
                                            border-radius:12px;
                                            margin-top:10px;
                                        "
                                    >

                                        <tr>

                                            <td
                                                style="
                                                    padding:22px;
                                                    color:#ffffff;
                                                "
                                            >

                                                <div
                                                    style="
                                                        font-size:14px;
                                                        opacity:0.9;
                                                        margin-bottom:5px;
                                                    "
                                                >
                                                    FIZETENDŐ ÖSSZEG
                                                </div>

                                                <div
                                                    style="
                                                        font-size:30px;
                                                        font-weight:bold;
                                                    "
                                                >
                                                    ' . number_format(
                                                        $booking['total_price'],
                                                        0,
                                                        ',',
                                                        ' '
                                                    ) . ' Ft
                                                </div>
                                            </td>
                                        </tr>
                                    </table>

                                    <p
                                        style="
                                            margin:30px 0 0 0;
                                            font-size:15px;
                                            line-height:1.6;
                                            color:#555555;
                                        "
                                    >
                                        Ha bármilyen kérdése van a foglalásával kapcsolatban,
                                        kérjük, vegye fel velünk a kapcsolatot.
                                    </p>
                                </td>
                            </tr>

                            <tr>

                                <td
                                    style="
                                        background:#f8f9fa;
                                        padding:25px 30px;
                                        text-align:center;
                                        border-top:1px solid #eeeeee;
                                    "
                                >

                                    <div
                                        style="
                                            font-size:16px;
                                            font-weight:bold;
                                            color:#333333;
                                            margin-bottom:6px;
                                        "
                                    >
                                        Vendégház.hu
                                    </div>

                                    <div
                                        style="
                                            font-size:13px;
                                            color:#888888;
                                            line-height:1.5;
                                        "
                                    >
                                        Köszönjük, hogy minket választott!
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </body>
    </html>';

    $config = require __DIR__ . '/config.php';
    $mail_sent = false;

    if ((int)$booking['confirmation_email_sent'] === 0) {

        $mail = new PHPMailer(true);

        try {

            $mail->isSMTP();

            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = $config['mail']['username'];
            $mail->Password = $config['mail']['password'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            $mail->CharSet = 'UTF-8';

            $mail->setFrom(
                $config['mail']['username'],
                'Vendégház.hu'
            );

            $mail->addAddress(
                $booking['email'],
                $booking['last_name'] . ' ' . $booking['first_name']
            );

            $mail->isHTML(true);

            $mail->Subject =
                'Foglalás visszaigazolása #' . $booking['id'];

            $mail->Body = $email_html;

            $mail->send();

            try {
                $notificationMail = new PHPMailer(true);

                $notificationMail->isSMTP();
                $notificationMail->Host = 'smtp.gmail.com';
                $notificationMail->SMTPAuth = true;
                $notificationMail->Username = $config['mail']['username'];
                $notificationMail->Password = $config['mail']['password'];
                $notificationMail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $notificationMail->Port = 587;
                $notificationMail->CharSet = 'UTF-8';

                $notificationMail->setFrom(
                    $config['mail']['username'],
                    'Vendégház.hu'
                );

                $notificationMail->addAddress('viktoriamolnar2005@gmail.com');

                $notificationMail->isHTML(true);
                $notificationMail->Subject =
                    'Új foglalás érkezett – foglalási azonosító: #' .
                    htmlspecialchars((string)$booking['id'], ENT_QUOTES, 'UTF-8');
                $e = static function ($value) {
                return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
            };

            $notificationMail->Body = '
                <!DOCTYPE html>
                <html lang="hu">
                    <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <title>Új foglalás érkezett</title>
                    </head>

                    <body style="
                        margin:0;
                        padding:0;
                        background:#f3f5f7;
                        font-family:Arial, Helvetica, sans-serif;
                        color:#333333;
                    ">

                        <table width="100%" cellpadding="0" cellspacing="0" border="0"
                        style="background:#f3f5f7;padding:30px 10px;">
                            <tr>
                                <td align="center">

                                    <table width="650" cellpadding="0" cellspacing="0" border="0"
                                    style="
                                        max-width:650px;
                                        width:100%;
                                        background:#ffffff;
                                        border-radius:16px;
                                        overflow:hidden;
                                        box-shadow:0 5px 20px rgba(0,0,0,0.08);
                                    ">

                            <tr>
                                <td style="
                                    background:#198754;
                                    padding:35px 30px;
                                    text-align:center;
                                    color:#ffffff;
                                ">
                                    <div style="font-size:30px;font-weight:bold;margin-bottom:8px;">
                                        Vendégház.hu
                                    </div>

                                    <div style="font-size:20px;font-weight:bold;">
                                        Új foglalás érkezett!
                                    </div>

                                    <div style="font-size:14px;margin-top:8px;">
                                        Adminisztrációs értesítés
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td style="padding:35px 30px;">

                                    <h2 style="margin:0 0 15px;font-size:24px;color:#222222;">
                                        Új foglalás érkezett a rendszerbe!
                                    </h2>

                                    <p style="font-size:16px;line-height:1.6;margin:0 0 25px;color:#555555;">
                                        Új vendégfoglalás érkezett a Vendégház.hu oldalon.
                                        Az alábbiakban megtalálod a foglalás és a vendég által megadott adatokat.
                                    </p>

                                    <!-- FOGLALÁSI AZONOSÍTÓ -->
                                    <table width="100%" cellpadding="0" cellspacing="0" border="0"
                                        style="background:#f0f8f4;border-radius:12px;margin-bottom:25px;">
                                        <tr>
                                            <td style="padding:20px;text-align:center;">
                                                <div style="font-size:13px;color:#777777;margin-bottom:5px;">
                                                    FOGLALÁSI AZONOSÍTÓ
                                                </div>

                                                <div style="font-size:24px;font-weight:bold;color:#198754;">
                                                    #' . htmlspecialchars((string)$booking['id'], ENT_QUOTES, 'UTF-8') . '
                                                </div>
                                            </td>
                                        </tr>
                                    </table>

                                    <h3 style="margin:0 0 12px;font-size:18px;color:#222222;">
                                        🏡 Szállás adatai
                                    </h3>

                                    <table width="100%" cellpadding="0" cellspacing="0" border="0"
                                        style="border:1px solid #e5e5e5;border-radius:10px;margin-bottom:25px;">

                                        <tr>
                                            <td style="padding:16px 18px;border-bottom:1px solid #eeeeee;color:#777777;">
                                                Szállás
                                            </td>
                                            <td style="padding:16px 18px;border-bottom:1px solid #eeeeee;text-align:right;font-weight:bold;">
                                                ' . htmlspecialchars($house_name, ENT_QUOTES, 'UTF-8') . '
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="padding:16px 18px;border-bottom:1px solid #eeeeee;color:#777777;">
                                                Érkezés
                                            </td>
                                            <td style="padding:16px 18px;border-bottom:1px solid #eeeeee;text-align:right;font-weight:bold;">
                                                ' . htmlspecialchars($booking['arrival_date'], ENT_QUOTES, 'UTF-8') . '
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="padding:16px 18px;border-bottom:1px solid #eeeeee;color:#777777;">
                                                Távozás
                                            </td>
                                            <td style="padding:16px 18px;border-bottom:1px solid #eeeeee;text-align:right;font-weight:bold;">
                                                ' . htmlspecialchars($booking['departure_date'], ENT_QUOTES, 'UTF-8') . '
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="padding:16px 18px;border-bottom:1px solid #eeeeee;color:#777777;">
                                                Éjszakák száma
                                            </td>
                                            <td style="padding:16px 18px;border-bottom:1px solid #eeeeee;text-align:right;font-weight:bold;">
                                                ' . (
                                                    (new DateTime($booking['arrival_date']))
                                                    ->diff(new DateTime($booking['departure_date']))
                                                    ->days
                                                ) . ' éjszaka
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="padding:16px 18px;color:#777777;">
                                                Vendégek
                                            </td>
                                            <td style="padding:16px 18px;text-align:right;font-weight:bold;">
                                                ' . htmlspecialchars((string)$booking['guests'], ENT_QUOTES, 'UTF-8') . ' fő
                                            </td>
                                        </tr>
                                    </table>

                                    <h3 style="margin:0 0 12px;font-size:18px;color:#222222;">
                                        👤 Vendég kapcsolattartási adatai
                                    </h3>

                                    <table width="100%" cellpadding="0" cellspacing="0" border="0"
                                    style="border:1px solid #e5e5e5;border-radius:10px;margin-bottom:25px;">

                                        <tr>
                                            <td style="padding:14px 18px;border-bottom:1px solid #eeeeee;color:#777777;">
                                                Név
                                            </td>
                                            <td style="padding:14px 18px;border-bottom:1px solid #eeeeee;text-align:right;">
                                                ' . htmlspecialchars($booking['last_name'], ENT_QUOTES, 'UTF-8') . ' '
                                                . htmlspecialchars($booking['first_name'], ENT_QUOTES, 'UTF-8') . '
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="padding:14px 18px;border-bottom:1px solid #eeeeee;color:#777777;">
                                                Telefon
                                            </td>
                                            <td style="padding:14px 18px;border-bottom:1px solid #eeeeee;text-align:right;">
                                                ' . htmlspecialchars($booking['phone'], ENT_QUOTES, 'UTF-8') . '
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="padding:14px 18px;border-bottom:1px solid #eeeeee;color:#777777;">
                                                E-mail
                                            </td>
                                            <td style="padding:14px 18px;border-bottom:1px solid #eeeeee;text-align:right;word-break:break-word;">
                                                ' . htmlspecialchars($booking['email'], ENT_QUOTES, 'UTF-8') . '
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="padding:14px 18px;color:#777777;">
                                                Cím
                                            </td>
                                            <td style="padding:14px 18px;text-align:right;">
                                                ' . htmlspecialchars($booking['zip_code'], ENT_QUOTES, 'UTF-8') . ' '
                                                . htmlspecialchars($booking['city'], ENT_QUOTES, 'UTF-8') . '<br>'
                                                . htmlspecialchars($booking['street_address'], ENT_QUOTES, 'UTF-8') . '
                                            </td>
                                        </tr>
                                    </table>
                                    ';

                                    if (!empty($booking['message'])) {
                                        $notificationMail->Body .= '

                                            <h3 style="margin:0 0 12px;font-size:18px;color:#222222;">
                                                💬 A vendég megjegyzése
                                            </h3>

                                            <div style="
                                                background:#f8f9fa;
                                                border-left:4px solid #198754;
                                                padding:16px 18px;
                                                margin-bottom:25px;
                                                border-radius:6px;
                                                line-height:1.6;
                                                color:#555555;
                                            ">
                                                ' . nl2br(htmlspecialchars($booking['message'], ENT_QUOTES, 'UTF-8')) . '
                                            </div>
                                        ';
                                    }

                                    $notificationMail->Body .= $payment_info;

                                    $notificationMail->Body .= '

                                    <table width="100%" cellpadding="0" cellspacing="0" border="0"
                                        style="background:#198754;border-radius:12px;margin-top:10px;">
                                        <tr>
                                            <td style="padding:22px;color:#ffffff;">
                                                <div style="font-size:14px;opacity:0.9;margin-bottom:5px;">
                                                    FIZETENDŐ ÖSSZEG
                                                </div>

                                                <div style="font-size:30px;font-weight:bold;">
                                                    ' . number_format((float)$booking['total_price'], 0, ',', ' ') . ' Ft
                                                </div>
                                            </td>
                                        </tr>
                                    </table>

                                    <p style="margin:30px 0 0;font-size:15px;line-height:1.6;color:#555555;">
                                        Kérjük, ellenőrizd a foglalás részleteit, és szükség esetén intézkedj
                                        a foglalással kapcsolatban.
                                    </p>
                                </td>
                            </tr>

                            <tr>
                                <td style="
                                    background:#f8f9fa;
                                    padding:25px 30px;
                                    text-align:center;
                                    border-top:1px solid #eeeeee;
                                ">
                                    <div style="font-size:16px;font-weight:bold;color:#333333;margin-bottom:6px;">
                                        Vendégház.hu
                                    </div>

                                    <div style="font-size:13px;color:#888888;line-height:1.5;">
                                        Automatikus adminisztrációs értesítés új foglalásról.
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </body>
                </html>
            ';
        
            $notificationMail->send();

        } catch (Exception $notificationError) {
            error_log('Admin értesítő e-mail hiba: ' . $notificationError->getMessage());
        }

        $stmt = $pdo->prepare("
            UPDATE bookings
            SET confirmation_email_sent = 1
            WHERE id = ?
        ");

        $stmt->execute([
            $booking['id']
        ]);

        $mail_sent = true;

    } catch (Exception $e) {

        $mail_sent = false;
    }

    } else {

        $mail_sent = true;
    }
?>

<!DOCTYPE html>
<html lang="hu">

    <head>

        <meta charset="UTF-8">
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1.0"
        >

        <title>Foglalás sikeres</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>

            body {
                background: #f5f5f5;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .success-card {
                background: white;
                max-width: 550px;
                width: 100%;
                padding: 45px;
                border-radius: 25px;
                text-align: center;
                box-shadow:
                    0 10px 30px rgba(0,0,0,.08);
            }
        </style>
    </head>

    <body>
        <div class="success-card">

            <h1 class="mb-4">
                Foglalás sikeres!
            </h1>

            <?php if ($mail_sent): ?>

                <p class="fs-5">
                    Köszönjük a foglalását!
                </p>

                <p>
                    A foglalás visszaigazolását elküldtük
                    a megadott email címre.
                </p>

                <p class="text-muted">
                    Kérjük, ellenőrizze a beérkező levelei között.
                </p>

            <?php else: ?>

                <p class="fs-5">
                    A foglalását sikeresen rögzítettük.
                </p>

                <p>
                    A visszaigazoló email elküldése
                    azonban nem sikerült.
                </p>

                <p class="text-muted">
                    Kérjük, vegye fel velünk a kapcsolatot.
                </p>
            <?php endif; ?>

            <a
                href="index.php"
                class="btn btn-success mt-3"
            >
                Vissza a főoldalra
            </a>
        </div>
    </body>
</html>
