<?php
    session_start();

    require 'db.php';
    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';

    $message = '';
    $message_type = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $order_number = trim($_POST['order_number'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($order_number === '' || $email === '') {

            $message = 'Kérjük, töltsd ki mindkét mezőt!';
            $message_type = 'danger';
        }

        elseif (!ctype_digit($order_number)) {

            $message = 'A rendelésszám csak számokat tartalmazhat!';
            $message_type = 'danger';
        }

        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $message = 'Kérjük, adj meg egy érvényes e-mail címet!';
            $message_type = 'danger';
        }

        else {

            $stmt = $pdo->prepare("
                SELECT 
                    id,
                    email,
                    status,
                    last_name,
                    first_name,
                    arrival_date,
                    departure_date,
                    guests,
                    total_price,
                    house_id
                FROM bookings
                WHERE id = :id
                AND email = :email
                LIMIT 1
            ");

            $stmt->execute([
                ':id' => $order_number,
                ':email' => $email
            ]);

            $booking = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$booking) {
                $message = 'Nem található foglalás a megadott adatokkal!';
                $message_type = 'danger';
            } elseif (
                in_array(
                    mb_strtolower(trim($booking['status']), 'UTF-8'),
                    ['lemondásra vár', 'lemondva', 'Archív'],
                    true
                )
            ) {
                $message = 'Ehhez a foglaláshoz már korábban lemondási kérelmet küldtél, vagy a foglalás már le lett mondva.';
                $message_type = 'warning';
            }
            else {

                $update = $pdo->prepare("
                    UPDATE bookings
                    SET status = :status
                    WHERE id = :id
                    AND email = :email
                ");

                $success = $update->execute([
                    ':status' => 'Lemondásra vár',
                    ':id' => $order_number,
                    ':email' => $email
                ]);

                if ($success) {

                    $config = require __DIR__ . '/config.php';
                    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

                    try {

                        $mail->isSMTP();

                        $mail->Host = 'smtp.gmail.com';
                        $mail->SMTPAuth = true;

                        $mail->Username = $config['mail']['username'];
                        $mail->Password = $config['mail']['password'];

                        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                        $mail->Port = 587;

                        $mail->CharSet = 'UTF-8';

                        $mail->setFrom(
                            $config['mail']['username'],
                            'Vendégház.hu'
                        );

                        $mail->addAddress(
                            'viktoriamolnar2005@gmail.com'
                        );

                        $mail->isHTML(true);

                        $mail->Subject = 'Lemondási kérelem - Foglalás #' . $booking['id'];

                        $mail->Body = '

                        <!DOCTYPE html>
                        <html lang="hu">

                            <head>
                                <meta charset="UTF-8">
                            </head>

                            <body style="
                                font-family: Arial, sans-serif;
                                background:#f5f5f5;
                                padding:30px;
                            ">

                                <div style="
                                    max-width:600px;
                                    margin:0 auto;
                                    background:#ffffff;
                                    padding:30px;
                                    border-radius:10px;
                                ">

                                    <h2 style="color:#dc3545;">
                                        Lemondási kérelem érkezett
                                    </h2>

                                    <p>
                                        Egy vendég lemondási kérelmet küldött a weboldalon.
                                    </p>

                                    <hr>

                                    <p>
                                        <strong>Foglalási azonosító:</strong>
                                        #' . htmlspecialchars($booking['id']) . '
                                    </p>

                                    <p>
                                        <strong>Vendég neve:</strong>
                                        ' . htmlspecialchars(
                                            $booking['last_name'] . ' ' . $booking['first_name']
                                        ) . '
                                    </p>

                                    <p>
                                        <strong>E-mail cím:</strong>
                                        ' . htmlspecialchars($booking['email']) . '
                                    </p>

                                    <p>
                                        <strong>Érkezés:</strong>
                                        ' . htmlspecialchars($booking['arrival_date']) . '
                                    </p>

                                    <p>
                                        <strong>Távozás:</strong>
                                        ' . htmlspecialchars($booking['departure_date']) . '
                                    </p>

                                    <p>
                                        <strong>Vendégek száma:</strong>
                                        ' . htmlspecialchars($booking['guests']) . '
                                    </p>

                                    <p>
                                        <strong>Végösszeg:</strong>
                                        ' . number_format(
                                            $booking['total_price'],
                                            0,
                                            ',',
                                            ' '
                                        ) . ' Ft
                                    </p>

                                    <hr>

                                    <p style="
                                        color:#dc3545;
                                        font-weight:bold;
                                    ">
                                        A foglalás státusza:
                                        Lemondásra vár
                                    </p>

                                    <p>
                                        A lemondást az adminisztrációs felületen
                                        ellenőrizni és véglegesíteni szükséges.
                                    </p>
                                </div>
                            </body>
                        </html>
                        ';

                        $mail->AltBody =
                            "Lemondási kérelem érkezett.\n\n" .
                            "Foglalási azonosító: #" . $booking['id'] . "\n" .
                            "Vendég neve: " . $booking['last_name'] . ' ' . $booking['first_name'] . "\n" .
                            "E-mail: " . $booking['email'] . "\n" .
                            "Érkezés: " . $booking['arrival_date'] . "\n" .
                            "Távozás: " . $booking['departure_date'] . "\n" .
                            "Vendégek száma: " . $booking['guests'] . "\n" .
                            "Végösszeg: " . number_format($booking['total_price'], 0, ',', ' ') . " Ft\n\n" .
                            "A foglalás státusza: Lemondásra vár.";

                        $mail->send();

                    } catch (Exception $e) {
                        // Az email hibája nem akadályozza meg a lemondási kérelem mentését.
                    }

                    $message = 'Lemondási kérelem elküldve.';
                    $message_type = 'success';

                } else {

                    $message = 'Hiba történt a foglalás lemondása közben.';
                    $message_type = 'danger';
                }
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="hu">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Lemondás</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>

            body {
                background: #f5f5f5;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            .withdrawal-wrapper {
                flex: 1;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 60px 15px;
            }

            .withdrawal-card {
                background: #ffffff;
                border-radius: 25px;
                padding: 40px;
                max-width: 600px;
                width: 100%;
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            }

            .withdrawal-card h2 {
                font-weight: bold;
                text-align: center;
                margin-bottom: 15px;
            }

            .withdrawal-description {
                text-align: center;
                color: #666;
                line-height: 1.6;
                margin-bottom: 30px;
            }

            .withdrawal-card .form-label {
                font-weight: 600;
            }

            .withdrawal-card .form-control {
                border-radius: 10px;
                padding: 12px 15px;
            }

            .withdrawal-card .form-control:focus {
                border-color: #198754;
                box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.15);
            }

            .withdrawal-card .btn {
                border-radius: 10px;
                padding: 12px;
                font-weight: 600;
            }

            .withdrawal-card .alert {
                border-radius: 10px;
            }

            footer p {
                margin-bottom: 6px;
            }

            footer a {
                color: white;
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

    <main class="withdrawal-wrapper">

        <div class="withdrawal-card">

            <h2>
                Lemondási kérelem
            </h2>

            <p class="withdrawal-description">

                Az alábbi űrlapon online bejelentheti lemondási szándékát egy korábbi fogalással kapcsolatban.
                A foglalás lemondásához kérjük, adja meg a foglalási azonosítót és a foglalás során megadott e-mail címet.
            </p>

            <?php if ($message !== ''): ?>

                <div
                    class="alert alert-<?= htmlspecialchars($message_type) ?>"
                    role="alert"
                >

                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <form
                action=""
                method="POST"
            >

                <div class="mb-3">

                    <label
                        for="order_number"
                        class="form-label"
                    >
                        Foglalási azonosító
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="order_number"
                        name="order_number"
                        placeholder="Pl. 46"
                        value="<?= htmlspecialchars($_POST['order_number'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="mb-4">

                    <label
                        for="email"
                        class="form-label"
                    >
                        E-mail cím
                    </label>

                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        placeholder="pelda@gmail.com"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        required
                    >
                </div>

                <button
                    type="submit"
                    class="btn btn-success w-100"
                >
                    Foglalás lemondása
                </button>
            </form>
        </div>
    </main>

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
                    <a href="login.php">Fiókom</a>
                    <span>Publikáta: Molnár WebDesign</span>
                </div>
            </div>
        </div>
    </body>
</html>

