<?php
    require 'db.php';

    $error = "";
    $message = "";
    $token = $_GET['token'] ?? $_POST['token'] ?? '';
    $user = false;

    if ($token === '') {

        $error = "Érvénytelen vagy hiányzó visszaállító link.";

    } else {

        $stmt = $pdo->prepare("
            SELECT id, password, reset_expires
            FROM users
            WHERE reset_token = :token
            LIMIT 1
        ");

        $stmt->execute([
            ':token' => $token
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {

            $error = "A jelszó-visszaállító link érvénytelen.";

        } elseif (empty($user['reset_expires']) || strtotime($user['reset_expires']) <= time()) {

            $error = "A jelszó-visszaállító link lejárt.";
            $user = false;
        }
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST" && $user) {

        $password = $_POST['password'] ?? '';
        $password_confirm = $_POST['password_confirm'] ?? '';

        if (strlen($password) < 8) {

            $error = "A jelszónak legalább 8 karakter hosszúnak kell lennie.";
        } elseif ($password !== $password_confirm) {

            $error = "A két jelszó nem egyezik.";
        } elseif (password_verify($password, $user['password'])) {

            $error = "Az új jelszó nem lehet azonos a jelenlegi jelszóval.";
        } else {

            $password_hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $stmt = $pdo->prepare("
                UPDATE users
                SET password = :password,
                    reset_token = NULL,
                    reset_expires = NULL
                WHERE id = :id
            ");

            $stmt->execute([
                ':password' => $password_hash,
                ':id' => $user['id']
            ]);

            $message = "A jelszavad sikeresen megváltozott.";
            $user = false;
        }
    }
?>

<!DOCTYPE html>
<html lang="hu">

    <head>

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Új jelszó beállítása</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>

            body{
                background:#f5f5f5;
                min-height:100vh;
                display:flex;
                flex-direction:column;
            }

            .reset-wrapper{
                flex:1;
                display:flex;
                justify-content:center;
                align-items:center;
                padding:50px 15px;
            }

            .reset-card{
                background:white;
                border-radius:25px;
                padding:40px;
                max-width:450px;
                width:100%;
            }

            .reset-card h2{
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

                    <a class="text-light text-decoration-none me-3" href="info.php#kapcsolat">
                        Kapcsolat
                    </a>

                    <a class="text-light text-decoration-none" href="info.php#aszf">
                        ÁSZF
                    </a>
                </div>
            </div>
        </nav>

        <div class="reset-wrapper">

            <div class="reset-card shadow-lg">

                <h2>Új jelszó beállítása</h2>

                <?php if ($error && !$user): ?>

                    <div class="alert alert-danger">

                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <?php if ($message): ?>

                    <div class="alert alert-success">

                        <?= htmlspecialchars($message) ?>
                        <div class="mt-3">

                            <a href="login.php" class="btn btn-success">
                                Bejelentkezés
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!$message && $user): ?>

                    <form method="POST">

                        <?php if ($error): ?>

                            <div class="alert alert-danger mb-3">

                                <?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>

                        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

                        <div class="mb-3">

                            <label class="form-label">
                                Új jelszó
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                minlength="8"
                                required
                            >
                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Új jelszó ismét
                            </label>

                            <input
                                type="password"
                                name="password_confirm"
                                class="form-control"
                                minlength="8"
                                required
                            >
                        </div>

                        <button
                            type="submit"
                            class="btn btn-success w-100"
                        >
                            Új jelszó mentése
                        </button>

                        <div class="text-center mt-3">

                            <a
                                href="login.php"
                                class="text-success text-decoration-none"
                            >
                                Vissza a bejelentkezéshez
                            </a>
                        </div>
                    </form>
                <?php endif; ?>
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
                                style="color:white; text-decoration:none; margin-right:15px;"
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
                            <a
                                style="color:white; text-decoration:none;"
                            >

                                <svg
                                    width="28"
                                    height="28"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >

                                    <rect
                                        x="3"
                                        y="3"
                                        width="18"
                                        height="18"
                                        rx="5"
                                    />

                                    <circle
                                        cx="12"
                                        cy="12"
                                        r="4"
                                    />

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

                    <div
                        class="col-md-2"
                        style="margin-left:-30px;"
                    >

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
                                style="border:0; border-radius:8px;"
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
                                style="border:0; border-radius:8px;"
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

                    <a href="booking_cancel.php">
                        Lemondás
                    </a>

                    <a href="info.php#lemondas">
                        Lemondási feltételek
                    </a>

                    <a href="login.php">
                        Fiókom
                    </a>

                    <span>
                        Publikáta: Molnár WebDesign
                    </span>
                </div>
            </div>
        </div>
    </body>
</html>