<?php

    session_start();

    require 'db.php';

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';

    $message = "";
    $error = "";

    if (isset($_GET['sent']) && $_GET['sent'] === '1') {

        $message =
            "Ha az e-mail címhez tartozik fiók, "
            . "hamarosan megkapod a jelszó-visszaállító e-mailt.";
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $email = trim($_POST['email']);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $error = "Kérjük, adj meg egy érvényes e-mail címet.";
        } else {

            $stmt = $pdo->prepare("
                SELECT id, email
                FROM users
                WHERE email = :email
                LIMIT 1
            ");

            $stmt->execute([
                ':email' => $email
            ]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {

                $token = bin2hex(random_bytes(32));

                $expires = date(
                    'Y-m-d H:i:s',
                    time() + 3600
                );

                $stmt = $pdo->prepare("
                    UPDATE users
                    SET reset_token = :token,
                        reset_expires = :expires
                    WHERE id = :id
                ");

                $stmt->execute([
                    ':token' => $token,
                    ':expires' => $expires,
                    ':id' => $user['id']
                ]);

                $reset_link =
                    "http://localhost/booking_project/reset_password.php?token="
                    . urlencode($token);

                $email_html = '
                    <!DOCTYPE html>
                    <html lang="hu">

                        <head>
                            <meta charset="UTF-8">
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
                                style="background:#f3f5f7; padding:30px 10px;"
                            >

                                <tr>

                                    <td align="center">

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
                                                <td style="
                                                    background:#198754;
                                                    padding:35px 30px;
                                                    text-align:center;
                                                    color:#ffffff;
                                                ">

                                                    <div style="
                                                        font-size:30px;
                                                        font-weight:bold;
                                                        margin-bottom:8px;
                                                    ">
                                                        Vendégház.hu
                                                    </div>

                                                    <div style="
                                                        font-size:18px;
                                                    ">
                                                        Jelszó visszaállítás
                                                    </div>
                                                </td>
                                            </tr>

                                            <!-- TARTALOM -->
                                            <tr>

                                                <td style="padding:35px 30px;">

                                                    <h2 style="
                                                        margin:0 0 15px 0;
                                                        font-size:24px;
                                                        color:#222222;
                                                    ">
                                                        Elfelejtetted a jelszavad?
                                                    </h2>

                                                    <p style="
                                                        font-size:16px;
                                                        line-height:1.6;
                                                        color:#555555;
                                                    ">
                                                        Jelszó visszaállítási kérelmet
                                                        indítottál a Vendégház.hu
                                                        adminisztrációs rendszerében.
                                                    </p>

                                                    <p style="
                                                        font-size:16px;
                                                        line-height:1.6;
                                                        color:#555555;
                                                    ">
                                                        Az új jelszó beállításához
                                                        kattints az alábbi gombra:
                                                    </p>

                                                    <div style="
                                                        text-align:center;
                                                        margin:30px 0;
                                                    ">

                                                        <a
                                                            href="' . $reset_link . '"
                                                            style="
                                                                display:inline-block;
                                                                background:#198754;
                                                                color:#ffffff;
                                                                text-decoration:none;
                                                                padding:14px 28px;
                                                                border-radius:8px;
                                                                font-size:16px;
                                                                font-weight:bold;
                                                            "
                                                        >
                                                            Új jelszó beállítása
                                                        </a>
                                                    </div>

                                                    <p style="
                                                        font-size:14px;
                                                        line-height:1.6;
                                                        color:#777777;
                                                    ">
                                                        A link 1 órán keresztül érvényes.
                                                    </p>

                                                    <p style="
                                                        font-size:14px;
                                                        line-height:1.6;
                                                        color:#777777;
                                                    ">
                                                        Ha nem te kérted a jelszó
                                                        visszaállítását, nincs teendőd.
                                                    </p>
                                                </td>
                                            </tr>

                                            <!-- LÁBLÉC -->
                                            <tr>

                                                <td style="
                                                    background:#f8f9fa;
                                                    padding:25px 30px;
                                                    text-align:center;
                                                    border-top:1px solid #eeeeee;
                                                ">

                                                    <div style="
                                                        font-size:16px;
                                                        font-weight:bold;
                                                        color:#333333;
                                                        margin-bottom:6px;
                                                    ">
                                                        Vendégház.hu
                                                    </div>

                                                    <div style="
                                                        font-size:13px;
                                                        color:#888888;
                                                    ">
                                                        Jelszó visszaállítás
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </body>
                    </html>
                ';

                $config = require __DIR__ . '/config.php';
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
                        $user['email']
                    );
                    
                    $mail->isHTML(true);
                    
                    $mail->Subject =
                        'Jelszó-visszaállítás - Vendégház.hu';

                    $mail->Body = $email_html;

                    $mail->send();

                    header("Location: " . $_SERVER['PHP_SELF'] . "?sent=1");
                    exit;
                } catch (Exception $e) {

                    $error =
                        "A visszaállító e-mail küldése "
                        . "sikertelen volt. Kérjük, próbáld újra később.";
                }

            } else {

                header("Location: " . $_SERVER['PHP_SELF'] . "?sent=1");
                exit;
            }
        }
    }
?>

<!DOCTYPE html>
    <html lang="hu">

    <head>

        <meta charset="UTF-8">

        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Elfelejtett jelszó</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>

            body{
                background:#f5f5f5;
                min-height:100vh;
                display:flex;
                flex-direction:column;
            }

            .forgot-wrapper{
                flex:1;
                display:flex;
                justify-content:center;
                align-items:center;
                padding:50px 15px;
            }

            .forgot-card{
                background:white;
                border-radius:25px;
                padding:40px;
                max-width:450px;
                width:100%;
            }

            .forgot-card h2{
                font-weight:bold;
                margin-bottom:30px;
                text-align:center;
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
        </style>
    </head>

    <body>

        <nav class="navbar navbar-expand-lg navbar-dark bg-success">

            <div class="container">

                <a class="navbar-brand fw-bold" href="index.php">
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

        <div class="forgot-wrapper">

            <div class="forgot-card shadow-lg">

                <h2>Elfelejtett jelszó</h2>

                <?php if ($error): ?>

                    <div class="alert alert-danger">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <?php if ($message): ?>

                    <div class="alert alert-success">
                        <?= htmlspecialchars($message) ?>
                    </div>
                <?php endif; ?>

                <form method="POST">

                    <div class="mb-4">

                        <label class="form-label">
                            E-mail cím
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            required
                            autocomplete="email"
                        >
                    </div>

                    <button
                        type="submit"
                        class="btn btn-success w-100"
                    >
                        Jelszó visszaállítás kérése
                    </button>
                </form>

                <div class="text-center mt-3">

                    <a
                        href="login.php"
                        class="text-success text-decoration-none"
                    >
                        ← Vissza a bejelentkezéshez
                    </a>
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
    </body>
</html>

