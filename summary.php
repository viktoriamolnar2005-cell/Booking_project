
<?php
    session_start();
    require 'db.php';

    if (isset($_POST['bookings'])) {
        $_SESSION['booking'] = $_POST;

        header("Location: summary.php");
        exit;
    }

    $house_id = $_SESSION['booking']['house_id'];

    $stmt = $pdo->prepare("
        SELECT
            standard_price,
            peak_period_price,
            once_cleaning_fee
        FROM houses
        WHERE id = ?
    ");

    $stmt->execute([$house_id]);

    $house = $stmt->fetch(PDO::FETCH_ASSOC);
    $standard_price = $house['standard_price'];
    $peak_period_price = $house['peak_period_price'];
    $once_cleaning_fee = $house['once_cleaning_fee'];
    $booking = $_SESSION['booking'];
    $arrival = new DateTime($_SESSION['booking']['arrival_date']);
    $departure = new DateTime($_SESSION['booking']['departure_date']);
    $days = $arrival->diff($departure)->days;

    $stmt = $pdo->prepare("
        SELECT
            start_month,
            start_day,
            end_month,
            end_day
        FROM peak_periods
        WHERE house_id = ?
    ");

    $stmt->execute([$house_id]);

    $peak_periods = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $is_special = false;

    $arrival_month = (int) $arrival->format('n');
    $arrival_day = (int) $arrival->format('j');

    $departure_month = (int) $departure->format('n');
    $departure_day = (int) $departure->format('j');

    foreach ($peak_periods as $period) {
        $start = new DateTime(
            date("Y-{$period['start_month']}-{$period['start_day']}")
        );

        $end = new DateTime(
            date("Y-{$period['end_month']}-{$period['end_day']}")
        );

        if ($end < $start) {
            $end->modify('+1 year');
        }

        $check_arrival = clone $arrival;
        $check_departure = clone $departure;

        if ($check_departure < $check_arrival) {
            $check_departure->modify('+1 year');
        }

        if (
            $check_arrival < $end &&
            $check_departure > $start
        ) {
            $is_special = true;
            break;
        }
    }

    if ($is_special) {
        $price_per_day = $peak_period_price;
    } else {
        $price_per_day = $standard_price;
    }

    $total_price = ($days * $price_per_day) + $once_cleaning_fee;

    if (isset($_POST['save_booking'])) {

        if (!isset($_POST['aszf'])) {
            $_SESSION['error'] = "A foglalás véglegesítéséhez kérjük fogadjon el minden feltételt!";
            header("Location: summary.php");
            exit;
        }

        if (!isset($_POST['not_robot']) || $_POST['not_robot'] !== '1') {
            $_SESSION['error'] = "Kérjük, igazold, hogy nem vagy robot!";
            header("Location: summary.php");
            exit;
        }

        if (!empty($_POST['website'])) {
            $_SESSION['error'] = "Hibás beküldés.";
            header("Location: summary.php");
            exit;
        }

        $sql = "INSERT INTO bookings (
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
            total_price,
            payment_method,
            status,
            street_address,
            message
        ) VALUES (
            :house_id,
            :arrival_date,
            :departure_date,
            :last_name,
            :first_name,
            :email,
            :phone,
            :guests,
            :zip_code,
            :city,
            :total_price,
            :payment_method,
            :status,
            :street_address,
            :message
        )";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':house_id' => $booking['house_id'],
            ':arrival_date' => $booking['arrival_date'],
            ':departure_date' => $booking['departure_date'],
            ':last_name' => $booking['last_name'],
            ':first_name' => $booking['first_name'],
            ':email' => $booking['email'],
            ':phone' => $booking['phone'],
            ':guests' => $booking['guests'],
            ':zip_code' => $booking['zip_code'],
            ':city' => $booking['city'],
            ':street_address' => $booking['street_address'],
            ':total_price' => $total_price,
            ':payment_method' => $_POST['payment_method'],
            ':status' => 'Érvényes Foglalás',
            ':message' => $booking['message']
        ]);

        $booking_id = $pdo->lastInsertId();
        unset($_SESSION['booking']);
        header("Location: booking_success.php?id=" . $booking_id);
        exit;
    }
?>

<!DOCTYPE html>
<html lang="hu">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Foglalás összesítő</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>
            body {
                background: #f5f5f5;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            .login-wrapper {
                flex: 1;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 50px 15px;
            }

            .login-card {
                background: white;
                border-radius: 25px;
                padding: 40px;
                max-width: 450px;
                width: 100%;
            }

            .login-card h2 {
                font-weight: bold;
                margin-bottom: 30px;
                text-align: center;
            }

            footer p {
                margin-bottom: 6px;
            }

            .container-box {
                max-width: 1200px;
                margin: 40px auto;
            }

            .card-box {
                background: #fff;
                border-radius: 18px;
                padding: 15px;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
                border: 1px solid #e9ecef;
            }

            .price-box {
                background: #fff;
                border-radius: 18px;
                padding: 15px;
                margin-bottom: 20px;
            }

            .title {
                font-weight: bold;
                margin-bottom: 25px;
                text-align: start;
            }

            textarea {
                resize: none;
            }

            .submit-btn {
                margin-top: 15px;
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

            .megjegyzes-szoveg {
                display: block;
                width: 100%;
                max-width: 100%;
                margin: 0;
                padding: 0;
                text-align: left;
                white-space: normal;
                overflow-wrap: anywhere;
                word-break: normal;
                line-height: 1.5;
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
                <a class="navbar-brand fw-bold" href="index.php">
                    Vendégház.hu
                </a>

                <div class="ms-auto">
                    <a class="text-light text-decoration-none me-3" href="info.php#kapcsolat">
                        Kapcsolat
                    </a>

                    <a class="text-light text-decoration-none" href="info.php#aszf">
                        ÁSZF
                    </a>
                </div>
            </div>
        </nav>

        <div class="container py-4">

            <h2 class="title">Foglalás véglegesítése</h2>

            <div class="row g-4">

                <div class="col-md-5">

                    <div class="card-box">

                        <form>
                            <h5 class="fw-bold mb-2">Személyes adatok</h5>
                            <hr class="my-2">

                            <div class="row mb-2">
                                <div class="col-4">
                                    <strong>Név:</strong>
                                </div>

                                <div class="col-8">
                                    <?= htmlspecialchars($booking['last_name']) ?>
                                    <?= htmlspecialchars($booking['first_name']) ?>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-4">
                                    <strong>Telefonszám:</strong>
                                </div>

                                <div class="col-8">
                                    <?= htmlspecialchars($booking['phone']) ?>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-4">
                                    <strong>Email-cím:</strong>
                                </div>

                                <div class="col-8">
                                    <?= htmlspecialchars($booking['email']) ?>
                                </div>
                            </div>

                            <h5 class="fw-bold mb-2">Cím</h5>
                            <hr class="my-2">

                            <p class="mb-4">
                                <?= htmlspecialchars($booking['zip_code']) ?>
                                <?= htmlspecialchars($booking['city']) ?>,
                                <?= htmlspecialchars($booking['street_address']) ?>
                            </p>

                            <h5 class="fw-bold mb-2">Foglalási adatok</h5>
                            <hr class="my-2">

                            <div class="row mb-2">
                                <div class="col-4">
                                    <strong>Érkezés napja:</strong>
                                </div>

                                <div class="col-8">
                                    <?= htmlspecialchars($booking['arrival_date']) ?>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-4">
                                    <strong>Távozás napja:</strong>
                                </div>

                                <div class="col-8">
                                    <?= htmlspecialchars($booking['departure_date']) ?>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-4">
                                    <strong>Vendégek száma:</strong>
                                </div>

                                <div class="col-8">
                                    <?= htmlspecialchars($booking['guests']) ?> fő
                                </div>
                            </div>

                            <h5 class="fw-bold mb-2">Megjegyzés</h5>
                            <hr class="my-2">

                            <p class="megjegyzes-szoveg">
                                <?= !empty($booking['message'])
                                    ? htmlspecialchars($booking['message'])
                                    : 'Nincs megjegyzés.' ?>
                            </p>
                        </form>
                    </div>
                </div>

                <div class="col-md-7">
                    <form method="POST">
                        <div class="row g-3">

                            <div class="col-md-6">

                                <div class="card-box price-box mb-3">
                                    <h5 class="fw-bold mb-2">Ár információ</h5>
                                    <hr class="my-2">

                                    <?php if ($is_special): ?>
                                        <p class="mb-1">
                                            <strong>Kiemelt időszaki díjszabás!</strong>
                                        </p>
                                    <?php endif; ?>

                                    <p class="mb-1">
                                        Éjszakánkénti ár:
                                        <strong>
                                            <?= number_format($price_per_day, 0, ',', ' ') ?> Ft
                                        </strong>
                                    </p>

                                    <p class="mb-1">
                                        Egyszeri takarítási díja:
                                        <strong>
                                            <?= number_format($once_cleaning_fee, 0, ',', ' ') ?> Ft
                                        </strong>
                                    </p>

                                    <p class="mb-1">
                                        Foglalt éjszakák száma:
                                        <strong><?= $days ?></strong>
                                    </p>

                                    <p class="mb-0">
                                        Fizetendő végösszeg:
                                        <strong>
                                            <?= number_format($total_price, 0, ',', ' ') ?> Ft
                                        </strong>
                                    </p>
                                </div>

                                <div class="card-box">
                                    <h5 class="fw-bold mb-2">Fizetési mód</h5>
                                    <hr class="my-2">

                                    <div class="form-check">
                                        <input
                                            class="form-check-input"
                                            type="radio"
                                            name="payment_method"
                                            id="payment_cash"
                                            value="Fizetésre vár"
                                            required
                                        >

                                        <label
                                            class="form-check-label"
                                            for="payment_cash"
                                        >
                                            Készpénzes fizetés a helyszínen
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input
                                            class="form-check-input"
                                            type="radio"
                                            name="payment_method"
                                            id="payment_transfer"
                                            value="Utalásra vár"
                                            required
                                        >

                                        <label
                                            class="form-check-label"
                                            for="payment_transfer"
                                        >
                                            Banki átutalás
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">

                                <div class="card-box mb-3">

                                    <div class="form-check mb-1">

                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            id="aszf"
                                            name="aszf"
                                            value="1"
                                        >

                                        <label
                                            class="form-check-label"
                                            for="aszf"
                                        >
                                            Elolvastam és elfogadom az ÁSZF-ben és az Adatkezelési tájékoztatóban foglaltakat.
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            id="not_robot"
                                            name="not_robot"
                                            value="1"
                                            required
                                        >

                                        <label
                                            class="form-check-label"
                                            for="not_robot"
                                        >
                                            Nem vagyok robot.
                                        </label>
                                    </div>
                                </div>

                                <div style="display: none;">
                                    <label for="website">Weboldal</label>
                                    <input
                                        type="text"
                                        name="website"
                                        id="website"
                                        value=""
                                    >
                                </div>

                                <button
                                    type="submit"
                                    name="save_booking"
                                    class="btn btn-success w-100 btn-lg"
                                >
                                    Foglalás véglegesítése
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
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
                            <a
                                style="color: white; text-decoration: none; margin-right: 15px;"
                            >
                                <svg
                                    width="28"
                                    height="28"
                                    viewBox="0 0 24 24"
                                    fill="currentColor"
                                >
                                    <path d="M14 8h3V4h-3c-2.8 0-5 2.2-5 5v2H6v4h3v5h4v-5h3l1-4h-4V9c0-.6.4-1 1-1z"/>
                                </svg>
                            </a>

                            <!-- Instagram -->
                            <a style="color: white; text-decoration: none;">
                                <svg
                                    width="28"
                                    height="28"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <rect x="3" y="3" width="18" height="18" rx="5"/>
                                    <circle cx="12" cy="12" r="4"/>
                                    <circle
                                        cx="17.5"
                                        cy="6.5"
                                        r="1"
                                        fill="currentColor"
                                        stroke="none"
                                    />
                                </svg>
                            </a>
                        </p>
                    </div>

                    <div class="col-md-2" style="margin-left: -30px;">
                        <a class="text-light text-decoration-none d-block" href="info.php#rolunk">
                            Rólunk
                        </a>

                        <a class="text-light text-decoration-none d-block" href="info.php#impresszum">
                            Impresszum
                        </a>

                        <a class="text-light text-decoration-none d-block" href="info.php#aszf">
                            Ászf
                        </a>

                        <a class="text-light text-decoration-none d-block" href="info.php#adatkezeles">
                            Adatkezelési tájékoztató
                        </a>
                    </div>

                    <div class="col-md-3">
                        <p>✉️ E-mail: info@vendeghaz.hu</p>
                        <p>📞 Telefon: +36 30 123 4567</p>
                    </div>

                    <div class="col-md-3">
                        <p>🏠 Erdei Nyugalom Vendégház</p>
                        <p>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            3235 Mátraszentimre, Vendégáz utca 1.
                        </p>

                        <p>🏠 Panoráma Liget Vendégház</p>
                        <p>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            3235 Balatonfenyves, Vendégáz utca 2.
                        </p>
                    </div>

                    <br>

                    <div class="row justify-content-center">
                        <div class="col-md-5 mt-3">
                            <iframe
                                src="https://www.google.com/maps?q=Mátraszentimre&output=embed"
                                width="100%"
                                height="300"
                                style="border: 0; border-radius: 8px;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                            ></iframe>
                        </div>

                        <div class="col-md-5 mt-3">
                            <iframe
                                src="https://www.google.com/maps?q=Balatonfenyves&output=embed"
                                width="100%"
                                height="300"
                                style="border: 0; border-radius: 8px;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                            ></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <div class="footer-bottom">
            <div class="container">
                <div class="footer-links">
                    <span>
                        Copyright © <?php echo date('Y'); ?> Vendégház.hu
                    </span>

                    <a href="booking_cancel.php">Lemondás</a>

                    <a href="info.php#lemondas">
                        Lemondási feltételek
                    </a>

                    <a href="login.php">Fiókom</a>

                    <span>Publikáta: Molnár WebDesign</span>
                </div>
            </div>
        </div>
    </body>
</html>