<?php
    session_start();

    require 'db.php';

    require_once 'PHPMailer/src/Exception.php';
    require_once 'PHPMailer/src/PHPMailer.php';
    require_once 'PHPMailer/src/SMTP.php';

    if (
        !isset($_SESSION['admin']) ||
        $_SESSION['admin'] !== true
    ) {
        header("Location: index.php");
        exit;
    }

    $houseStmt = $pdo->query("
        SELECT id, title
        FROM houses
        ORDER BY title
    ");

    $houses = $houseStmt->fetchAll();

    $sql = "
        SELECT
            bookings.*,
            houses.title
        FROM bookings
        INNER JOIN houses
            ON bookings.house_id = houses.id
    ";

    $where = [];
    $params = [];

    $hasSearchFilter =
        !empty($_GET['booking_id']) ||
        !empty($_GET['name']) ||
        !empty($_GET['house']) ||
        !empty($_GET['status']) ||
        !empty($_GET['payment_method']) ||
        !empty($_GET['arrival']) ||
        !empty($_GET['departure']);

    /*
    * Ha nincs semmilyen szűrés, akkor csak a jövőbeli foglalások jelennek meg.
    */

    if (!$hasSearchFilter) {
        $where[] = "bookings.departure_date >= CURDATE()";
    }

    if (
        !empty($_GET['booking_id']) &&
        ctype_digit((string)$_GET['booking_id'])
    ) {
        $where[] = "bookings.id = ?";
        $params[] = (int)$_GET['booking_id'];
    }

    if (!empty($_GET['name'])) {

        $where[] = "
            CONCAT(
                bookings.last_name,
                ' ',
                bookings.first_name
            ) LIKE ?
        ";

        $params[] = "%" . $_GET['name'] . "%";
    }

    if (!empty($_GET['house'])) {

        $where[] = "bookings.house_id = ?";
        $params[] = $_GET['house'];
    }

    $engedelyezett_szurt_statuszok = [
        'Lemondva',
        'Archív',
        'Érvényes Foglalás',
        'Lemondásra vár'
    ];

    if (
        !empty($_GET['status']) &&
        in_array(
            $_GET['status'],
            $engedelyezett_szurt_statuszok,
            true
        )
    ) {

        $where[] = "bookings.status = ?";
        $params[] = $_GET['status'];
    }

    $engedelyezett_szurt_fizetesek = [
        'Fizetve',
        'Utalásra vár',
        'Átutalva',
        'Fizetésre vár'
    ];

    if (
        !empty($_GET['payment_method']) &&
        in_array(
            $_GET['payment_method'],
            $engedelyezett_szurt_fizetesek,
            true
        )
    ) {

        $where[] = "bookings.payment_method = ?";
        $params[] = $_GET['payment_method'];
    }

    if (
        !empty($_GET['arrival']) &&
        !empty($_GET['departure'])
    ) {

        $where[] = "
            bookings.arrival_date <= ?
            AND bookings.departure_date >= ?
        ";

        $params[] = $_GET['departure'];
        $params[] = $_GET['arrival'];
    }
    elseif (!empty($_GET['arrival'])) {

        $where[] = "bookings.arrival_date = ?";
        $params[] = $_GET['arrival'];
    }
    elseif (!empty($_GET['departure'])) {

        $where[] = "bookings.departure_date = ?";
        $params[] = $_GET['departure'];
    }

    if (count($where) > 0) {

        $sql .= " WHERE " . implode(" AND ", $where);
    }

    $sql .= "
        ORDER BY bookings.arrival_date ASC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $bookings = $stmt->fetchAll();

    if (
        $_SERVER['REQUEST_METHOD'] === 'POST' &&
        isset($_POST['status_modositas'])
    ) {

        $booking_id = $_POST['booking_id'] ?? null;
        $status = $_POST['status'] ?? null;

        $engedelyezett_statuszok = [
            'Lemondva',
            'Archív',
            'Érvényes Foglalás',
        ];

        if (
            !$booking_id ||
            !in_array(
                $status,
                $engedelyezett_statuszok,
                true
            )
        ) {

            header("Location: admin.php");
            exit;
        }

        if ($status === 'Lemondva') {

            $_SESSION['lemondas_megerosites'] = [
                'booking_id' => $booking_id
            ];

            header(
                "Location: admin.php?lemondas_megerositese=1"
            );
            exit;
        }

        $sql = "
            UPDATE bookings
            SET status = :status
            WHERE id = :booking_id
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':status' => $status,
            ':booking_id' => $booking_id
        ]);

        header("Location: admin.php");
        exit;
    }

    if (
        $_SERVER['REQUEST_METHOD'] === 'POST' &&
        isset($_POST['payment_modositas'])
    ) {

        $booking_id = $_POST['booking_id'] ?? null;

        $payment_method =
            $_POST['payment_method'] ?? null;

        $engedelyezett_fizetesek = [
            'Fizetve',
            'Utalásra vár',
            'Átutalva',
            'Fizetésre vár'
        ];

        if (
            $booking_id &&
            in_array(
                $payment_method,
                $engedelyezett_fizetesek,
                true
            )
        ) {

            $sql = "
                UPDATE bookings
                SET payment_method = :payment_method
                WHERE id = :booking_id
            ";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':payment_method' => $payment_method,
                ':booking_id' => $booking_id
            ]);
        }

        header("Location: admin.php");
        exit;
    }

    if (
        $_SERVER['REQUEST_METHOD'] === 'POST' &&
        isset($_POST['lemondas_veglegesites'])
    ) {

        $booking_id =
            $_POST['booking_id'] ?? null;

        $lemondas_dij =
            $_POST['lemondas_dij'] ?? null;

        $engedelyezett_lemondasok = [
            'Díjmentes',
            'Fizetendő'
        ];

        if (
            !$booking_id ||
            !in_array(
                $lemondas_dij,
                $engedelyezett_lemondasok,
                true
            )
        ) {

            header("Location: admin.php");
            exit;
        }

        $stmt = $pdo->prepare("
            SELECT
                id,
                email,
                first_name,
                last_name,
                arrival_date,
                departure_date,
                guests,
                total_price
            FROM bookings
            WHERE id = :booking_id
            LIMIT 1
        ");

        $stmt->execute([
            ':booking_id' => $booking_id
        ]);

        $booking =
            $stmt->fetch(PDO::FETCH_ASSOC);

        if ($booking) {

            $update = $pdo->prepare("
                UPDATE bookings
                SET status = 'Lemondva'
                WHERE id = :booking_id
            ");

            $success = $update->execute([
                ':booking_id' => $booking_id
            ]);

            if ($lemondas_dij === 'Díjmentes') {

                $lemondas_szoveg = '

                    <div style="
                        background:#e8f5e9;
                        border-left:5px solid #198754;
                        padding:15px;
                        margin:20px 0;
                    ">

                        <p style="margin:0;">
                            <strong>Díjmentes lemondás</strong>
                        </p>

                        <p style="margin:10px 0 0 0;">
                            A foglalás lemondása díjmentesen történt.
                            Önnek a lemondással kapcsolatban további
                            fizetési kötelezettsége nincs.
                        </p>
                    </div>
                ';
            }
            else {

                $lemondas_szoveg = '

                    <div style="
                        background:#fff3cd;
                        border-left:5px solid #ffc107;
                        padding:15px;
                        margin:20px 0;
                    ">

                        <p style="margin:0;">
                            <strong>Lemondási díj fizetendő</strong>
                        </p>

                        <p style="margin:10px 0 0 0;">
                            A foglalás kései lemondása miatt
                            lemondási díj fizetendő.
                        </p>

                        <p style="margin:10px 0 0 0;">
                            <strong>Fizetendő összege:</strong>
                            '
                            . number_format(
                                (float)$booking['total_price'],
                                0,
                                ',',
                                ' '
                            )
                            . ' Ft
                        </p>

                        <p style="margin:10px 0 0 0;">
                            A fizetendő összeggel és a fizetés módjával
                            kapcsolatban kérjük, vegye fel velünk
                            a kapcsolatot.
                        </p>
                    </div>
                ';
            }

            if ($success) {

                $config =
                    require __DIR__ . '/config.php';

                $mail =
                    new PHPMailer\PHPMailer\PHPMailer(true);

                try {

                    $mail->isSMTP();
                    $mail->Host =
                        'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username =
                        $config['mail']['username'];
                    $mail->Password =
                        $config['mail']['password'];
                    $mail->SMTPSecure =
                        PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;
                    $mail->CharSet = 'UTF-8';

                    $mail->setFrom(
                        $config['mail']['username'],
                        'Vendégház.hu'
                    );

                    $mail->addAddress(
                        $booking['email'],
                        $booking['last_name']
                        . ' '
                        . $booking['first_name']
                    );

                    $mail->isHTML(true);
                    $mail->Subject =
                        'Foglalás lemondása - #'
                        . $booking['id'];

                    $mail->Body = '

                    <!DOCTYPE html>
                    <html lang="hu">

                        <head>

                            <meta charset="UTF-8">

                            <title>
                                Foglalás lemondása
                            </title>

                        </head>

                        <body style="
                            margin:0;
                            padding:30px;
                            background:#f5f5f5;
                            font-family:Arial, sans-serif;
                            color:#333;
                        ">

                            <div style="
                                max-width:600px;
                                margin:0 auto;
                                background:#ffffff;
                                padding:30px;
                                border-radius:10px;
                            ">

                                <h2 style="
                                    margin-top:0;
                                    color:#dc3545;
                                ">
                                    Foglalás lemondva
                                </h2>

                                <p>
                                    Tisztelt
                                    <strong>'
                                    . htmlspecialchars(
                                        $booking['last_name']
                                        . ' '
                                        . $booking['first_name']
                                    )
                                    . '</strong>!
                                </p>

                                <p>
                                    Tájékoztatjuk, hogy az alábbi
                                    foglalását sikeresen lemondtuk.
                                </p>

                                <hr>

                                <p>
                                    <strong>
                                        Foglalási azonosító:
                                    </strong>
                                    #'
                                    . htmlspecialchars(
                                        $booking['id']
                                    )
                                    . '
                                </p>

                                <p>
                                    <strong>Érkezés:</strong>
                                    '
                                    . htmlspecialchars(
                                        $booking['arrival_date']
                                    )
                                    . '
                                </p>

                                <p>
                                    <strong>Távozás:</strong>
                                    '
                                    . htmlspecialchars(
                                        $booking['departure_date']
                                    )
                                    . '
                                </p>

                                <p>
                                    <strong>
                                        Vendégek száma:
                                    </strong>
                                    '
                                    . htmlspecialchars(
                                        $booking['guests']
                                    )
                                    . '
                                </p>

                                <p>
                                    <strong>
                                        Eredeti foglalási összeg:
                                    </strong>
                                    '
                                    . number_format(
                                        (float)$booking['total_price'],
                                        0,
                                        ',',
                                        ' '
                                    )
                                    . ' Ft
                                </p>

                                '
                                . $lemondas_szoveg
                                . '

                                <hr>

                                <p>
                                    Üdvözlettel,<br>
                                    <strong>Vendégház.hu</strong>
                                </p>
                            </div>
                        </body>
                    </html>
                    ';

                    if (
                        $lemondas_dij === 'Díjmentes'
                    ) {

                        $alt_lemondas_szoveg =
                            "A foglalás díjmentesen lett lemondva.\n"
                            . "Önnek további fizetési kötelezettsége nincs.";
                    }
                    else {

                        $alt_lemondas_szoveg =
                            "A foglalás kései lemondása miatt "
                            . "lemondási díj fizetendő.\n"

                            . "A foglalás összege: "
                            . number_format(
                                (float)$booking['total_price'],
                                0,
                                ',',
                                ' '
                            )
                            . " Ft.\n"

                            . "A fizetendő összeggel és a fizetés "
                            . "módjával kapcsolatban kérjük, "
                            . "vegye fel velünk a kapcsolatot.";
                    }

                    $mail->AltBody =
                        "Tisztelt "
                        . $booking['last_name']
                        . ' '
                        . $booking['first_name']
                        . "!\n\n"

                        . "A foglalását sikeresen lemondtuk.\n\n"

                        . "Foglalási azonosító: #"
                        . $booking['id']
                        . "\n"

                        . "Érkezés: "
                        . $booking['arrival_date']
                        . "\n"

                        . "Távozás: "
                        . $booking['departure_date']
                        . "\n"

                        . "Vendégek száma: "
                        . $booking['guests']
                        . "\n"

                        . "Eredeti foglalási összeg: "
                        . number_format(
                            (float)$booking['total_price'],
                            0,
                            ',',
                            ' '
                        )
                        . " Ft\n\n"

                        . $alt_lemondas_szoveg
                        . "\n\n"

                        . "Üdvözlettel,\n"
                        . "Vendégház.hu";

                    $mail->send();
                }
                catch (Exception $e) {

                    /*
                    * A foglalás ettől még lemondva marad!
                    */
                }
            }
        }

        unset(
            $_SESSION['lemondas_megerosites']
        );

        header("Location: admin.php");
        exit;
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

        <title>Foglalások</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>

            body {
                background:#f3f4f6;
            }

            .booking-card {
                background:white;
                border-radius:20px;
                overflow:hidden;
                display:flex;
                margin-bottom:25px;
                box-shadow:0 8px 25px rgba(0,0,0,0.08);
            }

            .booking-content {
                flex:1;
                padding:25px;
            }

            .booking-grid {
                display:grid;
                grid-template-columns:repeat(3, 1fr);
                gap:15px;
            }

            .field {
                background:#f8f9fa;
                padding:10px 12px;
                border-radius:12px;
            }

            .field small {
                display:block;
                font-size:11px;
                color:#888;
            }

            .field strong {
                font-size: 14px;
                font-weight: 500;
                color: #000;
            }

            .actions {
                margin-top:15px;
                display:flex;
                gap:15px;
                flex-wrap:wrap;
                align-items:center;
            }

            .action-form {
                display:flex;
                align-items:center;
                gap:8px;
                flex-wrap:nowrap;
            }

            .action-form label {
                margin:0;
                white-space:nowrap;
                font-size:14px;
                font-weight:500;
            }

            .action-form select {
                width:auto;
                min-width:180px;
            }

            .booking-image {
                width:280px;
                min-width:280px;
                background:#ddd;
            }

            .booking-image img {
                width:100%;
                height:100%;
                object-fit:cover;
            }

            .deleted-popup {
                position:fixed;
                top:20px;
                left:50%;
                transform:translateX(-50%);

                background:#ff1616d1;
                color:white;

                padding:15px 30px;
                border-radius:12px;

                font-size:18px;
                font-weight:600;

                box-shadow:
                    0 10px 25px rgba(0,0,0,0.15);

                z-index:9999;

                animation:slideDown 0.3s ease;
            }

            .accordion-button:not(.collapsed) {
                background-color:#e8f5e9;
                color:#146c43;
                box-shadow:none;
            }

            .accordion-button {
                background-color:white;
            }

            footer p{
                margin-bottom:6px;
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

            @media(max-width:900px) {

                .booking-card {
                    flex-direction:column;
                }

                .booking-image {
                    width:100%;
                    height:200px;
                }

                .booking-grid {
                    grid-template-columns:
                        repeat(2, 1fr);
                }

                .actions {
                    flex-direction:column;
                    align-items:flex-start;
                }

                .action-form {
                    width:100%;
                }
            }

            @media(max-width:576px) {

                .footer-links {
                    flex-direction:column;
                }

                .footer-links a {
                    border-left:none;
                    border-top:
                        1px solid #198754;
                    width:100%;
                    text-align:center;
                    padding:8px 0;
                }

                .footer-links span {
                    padding:8px 0;
                }

                .booking-grid {
                    grid-template-columns:1fr;
                }

                .field[style*="grid-column"] {
                    grid-column:span 1 !important;
                }

                .action-form {
                    width:100%;
                    flex-wrap:wrap;
                }

                .action-form select {
                    flex:1;
                    min-width:150px;
                }

                .action-form button {
                    flex-shrink:0;
                }
            }

            @keyframes slideDown {

                from {
                    opacity:0;
                    transform:
                        translate(-50%, -20px);
                }

                to {
                    opacity:1;
                    transform:
                        translate(-50%, 0);
                }
            }
        </style>
    </head>

    <body>

        <?php if(isset($_GET['deleted'])): ?>

            <div class="deleted-popup">

                Foglalás sikeresen törölve!
            </div>
        <?php endif; ?>

        <?php
            if (
                isset($_GET['lemondas_megerositese']) &&
                isset($_SESSION['lemondas_megerosites'])
            ):
        ?>
        
            <?php

                $lemondas_booking_id =
                    $_SESSION['lemondas_megerosites']['booking_id'];

                $stmt = $pdo->prepare("
                    SELECT
                        id,
                        first_name,
                        last_name,
                        email,
                        arrival_date
                    FROM bookings
                    WHERE id = :id
                    LIMIT 1
                ");

                $stmt->execute([
                    ':id' => $lemondas_booking_id
                ]);

                $lemondas_booking =
                    $stmt->fetch(PDO::FETCH_ASSOC);
            ?>

            <?php if ($lemondas_booking): ?>
                
                <?php
                    $today = new DateTime('today');
                    $arrival = new DateTime($lemondas_booking['arrival_date']);

                    $days_until_arrival = $today->diff($arrival)->days;

                    if ($arrival < $today) {
                        $days_until_arrival *= -1;
                    }
                ?>

                <div class="container mt-4">

                    <div class="card shadow-sm p-4">

                        <h4>
                            Biztosan le szeretnéd mondani ezt
                            a foglalást?
                        </h4>

                        <p>

                            <strong>
                                Foglalás
                                #<?= htmlspecialchars(
                                    $lemondas_booking['id']
                                ) ?>
                            </strong>
                        </p>

                        <p>
                            Vendég:
                            <?= htmlspecialchars(
                                $lemondas_booking['last_name']
                                . ' '
                                . $lemondas_booking['first_name']
                            ) ?>
                        </p>

                        <p>
                            E-mail:
                            <?= htmlspecialchars(
                                $lemondas_booking['email']
                            ) ?>
                        </p>

                        <p>
                            <strong>
                                Érkezés:
                                <?= htmlspecialchars($lemondas_booking['arrival_date']) ?>
                            </strong>
                        </p>

                        <p>
                            <strong>
                                Hátralévő napok:
                                <?= $days_until_arrival ?> nap
                            </strong>
                        </p>

                        <form method="POST">

                            <input
                                type="hidden"
                                name="lemondas_veglegesites"
                                value="1"
                            >

                            <input
                                type="hidden"
                                name="booking_id"
                                value="<?= htmlspecialchars(
                                    $lemondas_booking['id']
                                ) ?>"
                            >

                            <h5>
                                Lemondás típusa:
                            </h5>

                            <div class="mb-2">

                                <label>

                                    <input
                                        type="radio"
                                        name="lemondas_dij"
                                        value="Díjmentes"
                                        required
                                    >

                                    Díjmentes lemondás
                                </label>
                            </div>

                            <div class="mb-3">

                                <label>

                                    <input
                                        type="radio"
                                        name="lemondas_dij"
                                        value="Fizetendő"
                                        required
                                    >

                                    Lemondási díj fizetendő
                                </label>
                            </div>

                            <button
                                type="submit"
                                class="btn btn-danger"
                            >
                                Lemondás véglegesítése
                            </button>

                            <a
                                href="admin.php"
                                class="btn btn-secondary"
                            >
                                Mégsem
                            </a>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <nav class="navbar navbar-expand-lg navbar-dark bg-success">

            <div class="container">

                <a
                    class="navbar-brand fw-bold"
                    href="index.php"
                >
                    Vendégház.hu
                </a>

                <div class="ms-auto">

                    <a
                        class="btn btn-light me-2"
                        href="periods.php"
                    >
                        Időszakok
                    </a>

                    <a
                        class="btn btn-danger me-2"
                        href="logout.php?back=<?= urlencode(
                            $_SERVER['REQUEST_URI']
                        ) ?>"
                    >
                        Kijelentkezés
                    </a>

                    <a
                        class="text-light text-decoration-none me-3"
                        href="info.php#kapcsolat"
                    >
                        Kapcsolat
                    </a>

                    <a
                        class="text-light text-decoration-none"
                        href="info.php#aszf"
                    >
                        ÁSZF
                    </a>
                </div>
            </div>
        </nav>

        <div class="container py-5">

            <div
                class="accordion mb-4"
                id="filterAccordion"
            >

                <div
                    class="
                        accordion-item
                        border-0
                        shadow-sm
                        rounded-4
                        overflow-hidden
                    "
                >

                    <h2 class="accordion-header">

                        <button
                            class="
                                accordion-button
                                <?= !empty($_GET)
                                    ? ''
                                    : 'collapsed'
                                ?>
                                fw-bold
                            "
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#filterBox"
                        >

                            🔍 Foglalások szűrése
                        </button>
                    </h2>

                    <div
                        id="filterBox"
                        class="
                            accordion-collapse
                            collapse
                            <?= !empty($_GET)
                                ? 'show'
                                : ''
                            ?>
                        "
                    >

                        <div class="accordion-body">

                            <form method="GET">

                                <div class="row g-3">

                                    <div class="col-md-3">

                                        <label class="form-label">
                                            Foglalási azonosító
                                        </label>

                                        <input
                                            type="number"
                                            min="1"
                                            name="booking_id"
                                            class="form-control"
                                            placeholder="Pl. 67"
                                            value="<?= htmlspecialchars(
                                                $_GET['booking_id']
                                                ?? ''
                                            ) ?>"
                                        >
                                    </div>

                                    <div class="col-md-3">

                                        <label class="form-label">
                                            Vendég neve
                                        </label>

                                        <input
                                            type="text"
                                            name="name"
                                            class="form-control"
                                            placeholder="Név"
                                            value="<?= htmlspecialchars(
                                                $_GET['name']
                                                ?? ''
                                            ) ?>"
                                        >
                                    </div>

                                    <div class="col-md-3">

                                        <label class="form-label">
                                            Vendégház
                                        </label>

                                        <select
                                            name="house"
                                            class="form-select"
                                        >

                                            <option value="">
                                                Összes vendégház
                                            </option>

                                            <?php
                                                foreach ($houses as $h):
                                            ?>

                                                <option
                                                    value="<?= htmlspecialchars(
                                                        $h['id']
                                                    ) ?>"
                                                    <?= (
                                                        isset($_GET['house'])
                                                        &&
                                                        $_GET['house']
                                                        == $h['id']
                                                    )
                                                        ? 'selected'
                                                        : ''
                                                    ?>
                                                >

                                                    <?= htmlspecialchars(
                                                        $h['title']
                                                    ) ?>

                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-md-3">

                                        <label class="form-label">
                                            Státusz
                                        </label>

                                        <select
                                            name="status"
                                            class="form-select"
                                        >

                                            <option value="">
                                                Összes státusz
                                            </option>

                                            <option
                                                value="Érvényes Foglalás"
                                                <?= (
                                                    $_GET['status']
                                                    ?? ''
                                                )
                                                ===
                                                'Érvényes Foglalás'
                                                    ? 'selected'
                                                    : ''
                                                ?>
                                            >
                                                Érvényes Foglalás
                                            </option>

                                            <option
                                                value="Lemondva"
                                                <?= (
                                                        $_GET['status']
                                                        ?? ''
                                                    )
                                                    ===
                                                    'Lemondva'
                                                        ? 'selected'
                                                        : ''
                                                ?>
                                            >
                                                Lemondva
                                            </option>

                                            <option
                                                value="Lemondásra vár"
                                                <?= (
                                                        $_GET['status']
                                                        ?? ''
                                                    )
                                                    ===
                                                    'Lemondásra vár'
                                                        ? 'selected'
                                                        : ''
                                                ?>
                                            >
                                                Lemondásra vár
                                            </option>

                                            <option
                                                value="Archív"
                                                <?= (
                                                        $_GET['status']
                                                        ?? ''
                                                    )
                                                    ===
                                                    'Archív'
                                                        ? 'selected'
                                                        : ''
                                                ?>
                                            >
                                                Archív
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row g-3 mt-1">

                                    <div class="col-md-3">

                                        <label class="form-label">
                                            Fizetési mód
                                        </label>

                                        <select
                                            name="payment_method"
                                            class="form-select"
                                        >

                                            <option value="">
                                                Összes fizetési mód
                                            </option>

                                            <option
                                                value="Fizetésre vár"
                                                <?= (
                                                        $_GET['payment_method']
                                                        ?? ''
                                                    )
                                                    ===
                                                    'Fizetésre vár'
                                                        ? 'selected'
                                                        : ''
                                                ?>
                                            >
                                                Fizetésre vár
                                            </option>

                                            <option
                                                value="Utalásra vár"
                                                <?= (
                                                        $_GET['payment_method']
                                                        ?? ''
                                                    )
                                                    ===
                                                    'Utalásra vár'
                                                        ? 'selected'
                                                        : ''
                                                ?>
                                            >
                                                Utalásra vár
                                            </option>

                                            <option
                                                value="Átutalva"
                                                <?= (
                                                        $_GET['payment_method']
                                                        ?? ''
                                                    )
                                                    ===
                                                    'Átutalva'
                                                        ? 'selected'
                                                        : ''
                                                ?>
                                            >
                                                Átutalva
                                            </option>

                                            <option
                                                value="Fizetve"
                                                <?= (
                                                        $_GET['payment_method']
                                                        ?? ''
                                                    )
                                                    ===
                                                    'Fizetve'
                                                        ? 'selected'
                                                        : ''
                                                ?>
                                            >
                                                Fizetve
                                            </option>
                                        </select>
                                    </div>

                                    <div class="col-md-3">

                                        <label class="form-label">
                                            Érkezés
                                        </label>

                                        <input
                                            type="date"
                                            name="arrival"
                                            class="form-control"
                                            value="<?= htmlspecialchars(
                                                $_GET['arrival']
                                                ?? ''
                                            ) ?>"
                                        >
                                    </div>

                                    <div class="col-md-3">

                                        <label class="form-label">
                                            Távozás
                                        </label>

                                        <input
                                            type="date"
                                            name="departure"
                                            class="form-control"
                                            value="<?= htmlspecialchars(
                                                $_GET['departure']
                                                ?? ''
                                            ) ?>"
                                        >
                                    </div>

                                    <div
                                        class="
                                            col-md-3
                                            d-flex
                                            align-items-end
                                        "
                                    >

                                        <button
                                            type="submit"
                                            class="btn btn-success me-2"
                                        >
                                            Szűrés
                                        </button>

                                        <a
                                            href="admin.php"
                                            class="btn btn-secondary"
                                        >
                                            Törlés
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (count($bookings) === 0): ?>

                <div
                    class="
                        alert
                        alert-info
                        shadow-sm
                        rounded-4
                    "
                >

                    A megadott szűrési feltételeknek
                    nincs megfelelő foglalás.
                </div>
            <?php endif; ?>


            <?php foreach ($bookings as $b): ?>

                <div class="booking-card">

                    <div class="booking-content">

                        <div class="booking-grid">


                            <!-- ID -->

                            <div class="field">

                                <small>
                                    Foglalás azonosító
                                </small>

                                <strong>
                                    <?= htmlspecialchars(
                                        $b['id']
                                    ) ?>
                                </strong>
                            </div>

                            <div class="field">

                                <small>
                                    Foglalt ház
                                </small>

                                <strong>
                                    <?= htmlspecialchars(
                                        $b['title']
                                    ) ?>
                                </strong>
                            </div>

                            <div style="display: flex; gap: 25px;">

                                <div class="field" style="flex: 1;">

                                    <small>
                                        Érkezés dátuma
                                    </small>

                                    <strong>
                                        <?= htmlspecialchars(
                                            $b['arrival_date']
                                        ) ?>
                                    </strong>
                                </div>

                                <div class="field" style="flex: 1;">

                                    <small>
                                        Távozás dátuma
                                    </small>

                                    <strong>
                                        <?= htmlspecialchars(
                                            $b['departure_date']
                                        ) ?>
                                    </strong>
                                </div>
                            </div>

                            <div class="field">

                                <small>
                                    Teljes név
                                </small>

                                <strong>

                                    <?= htmlspecialchars(
                                        $b['last_name']
                                        . ' '
                                        . $b['first_name']
                                    ) ?>
                                </strong>
                            </div>

                            <div class="field">

                                <small>
                                    Email-cím
                                </small>

                                <strong>
                                    <?= htmlspecialchars(
                                        $b['email']
                                    ) ?>
                                </strong>
                            </div>

                            <div class="field">

                                <small>
                                    Telefonszám
                                </small>

                                <strong>
                                    <?= htmlspecialchars(
                                        $b['phone']
                                    ) ?>
                                </strong>
                            </div>

                            <div class="field">

                                <small>
                                    Vendégek száma
                                </small>

                                <strong>
                                    <?= htmlspecialchars(
                                        $b['guests']
                                    ) ?>
                                </strong>
                            </div>

                            <div class="field">

                                <small>
                                    Cím
                                </small>

                                <strong>

                                    <?= htmlspecialchars(
                                        $b['zip_code']
                                        . ', '
                                        . $b['city']
                                        . ' '
                                        . $b['street_address']
                                    ) ?>
                                </strong>
                            </div>

                            <div class="field">

                                <small>
                                    Foglalás díja
                                </small>

                                <strong>

                                    <?= number_format(
                                        (float)$b['total_price'],
                                        0,
                                        ',',
                                        ' '
                                    ) ?>
                                    Ft
                                </strong>
                            </div>

                            <div class="field">

                                <small>
                                    Fizetési mód
                                </small>

                                <strong>
                                    <?= htmlspecialchars(
                                        $b['payment_method']
                                    ) ?>
                                </strong>
                            </div>

                            <div class="field">

                                <small>
                                    Státusz
                                </small>

                                <strong>
                                    <?= htmlspecialchars(
                                        $b['status']
                                    ) ?>
                                </strong>
                            </div>

                            <div class="field">

                                <small>
                                    Foglalás időpontja
                                </small>

                                <strong>
                                    <?= htmlspecialchars(
                                        date(
                                            'Y. m. d. H:i',
                                            strtotime($b['created_at'])
                                        )
                                    ) ?>
                                </strong>
                            </div>

                            <div
                                class="field"
                                style="grid-column:span 3;"
                            >

                                <small>
                                    Megjegyzés
                                </small>

                                <strong>
                                    <?= htmlspecialchars(
                                        $b['message']
                                    ) ?>
                                </strong>
                            </div>
                        </div>

                        <div class="actions">

                            <form
                                method="POST"
                                action="delete.php"
                                onsubmit="
                                    return confirm(
                                        'Biztosan törlöd ezt a foglalást?'
                                    );
                                "
                            >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= htmlspecialchars(
                                        $b['id']
                                    ) ?>"
                                >

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                >
                                    Törlés
                                </button>
                            </form>

                            <form
                                method="POST"
                                class="action-form"
                            >

                                <input
                                    type="hidden"
                                    name="booking_id"
                                    value="<?= htmlspecialchars(
                                        $b['id']
                                    ) ?>"
                                >

                                <input
                                    type="hidden"
                                    name="status_modositas"
                                    value="1"
                                >

                                <label
                                    for="status_<?= htmlspecialchars(
                                        $b['id']
                                    ) ?>"
                                >
                                    Státusz:
                                </label>

                                <select
                                    id="status_<?= htmlspecialchars(
                                        $b['id']
                                    ) ?>"
                                    name="status"
                                    class="form-select form-select-sm"
                                >

                                    <option
                                        value="Lemondva"
                                        <?= $b['status']
                                            === 'Lemondva'
                                            ? 'selected'
                                            : ''
                                        ?>
                                    >
                                        Lemondva
                                    </option>

                                    <option
                                        value="Archív"
                                        <?= $b['status']
                                            === 'Archív'
                                            ? 'selected'
                                            : ''
                                        ?>
                                    >
                                        Archív
                                    </option>

                                    <option
                                        value="Érvényes Foglalás"
                                        <?= $b['status']
                                            === 'Érvényes Foglalás'
                                            ? 'selected'
                                            : ''
                                        ?>
                                    >
                                        Érvényes Foglalás
                                    </option>
                                </select>

                                <button
                                    type="submit"
                                    class="btn btn-success btn-sm"
                                >
                                    Mentés
                                </button>
                            </form>

                            <form
                                method="POST"
                                class="action-form"
                            >

                                <input
                                    type="hidden"
                                    name="booking_id"
                                    value="<?= htmlspecialchars(
                                        $b['id']
                                    ) ?>"
                                >

                                <input
                                    type="hidden"
                                    name="payment_modositas"
                                    value="1"
                                >

                                <label>
                                    Fizetési mód:
                                </label>

                                <select
                                    name="payment_method"
                                    class="form-select form-select-sm"
                                >

                                    <option
                                        value="Fizetésre vár"
                                        <?= $b['payment_method']
                                            === 'Fizetésre vár'
                                            ? 'selected'
                                            : ''
                                        ?>
                                    >
                                        Fizetésre vár
                                    </option>

                                    <option
                                        value="Utalásra vár"
                                        <?= $b['payment_method']
                                            === 'Utalásra vár'
                                            ? 'selected'
                                            : ''
                                        ?>
                                    >
                                        Utalásra vár
                                    </option>

                                    <option
                                        value="Átutalva"
                                        <?= $b['payment_method']
                                            === 'Átutalva'
                                            ? 'selected'
                                            : ''
                                        ?>
                                    >
                                        Átutalva
                                    </option>
                                    <option
                                        value="Fizetve"
                                        <?= $b['payment_method']
                                            === 'Fizetve'
                                            ? 'selected'
                                            : ''
                                        ?>
                                    >
                                        Fizetve
                                    </option>
                                </select>

                                <button
                                    type="submit"
                                    class="btn btn-success btn-sm"
                                >
                                    Mentés
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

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
            </footer>
            
            <div class="footer-bottom">
                <div class="container">
                    <div class="footer-links">
                        <span>Copyright © <?php echo date('Y'); ?> Vendégház.hu</span>
                        <a href="booking_cancel.php">Lemondás</a>
                        <a href="info.php#lemondas">Lemondási feltételek</a>
                        <span>Fiókom</span>
                        <span>Publikáta: Molnár WebDesign</span>
                    </div>
                </div>
            </div>

        <script>

        setTimeout(() => {

            const popup =
                document.querySelector(
                    '.deleted-popup'
                );

            if (popup) {
                popup.style.opacity = '0';
                popup.style.transition =
                    '0.5s';

                setTimeout(() => {
                    popup.remove();
                }, 1000);
            }
        }, 1000);
        </script>

        <script
            src="
                https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js
            "
        ></script>
    </body>
</html>