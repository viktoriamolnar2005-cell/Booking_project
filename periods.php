<?php
    session_start();
    require 'db.php';

    if (
        !isset($_SESSION['admin']) ||
        $_SESSION['admin'] !== true
    ) {
        header("Location: index.php");
        exit;
    }

    $stmt = $pdo->prepare("
        SELECT *
        FROM peak_periods
        WHERE house_id = ?
        ORDER BY start_month, start_day
    ");

    $stmt->execute([1]);
    $house1_periods = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt->execute([2]);
    $house2_periods = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if(isset($_POST['add_period'])){

        $stmt = $pdo->prepare("
            INSERT INTO peak_periods
            (
                house_id,
                start_month,
                start_day,
                end_month,
                end_day
            )
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $_POST['house_id'],
            $_POST['start_month'],
            $_POST['start_day'],
            $_POST['end_month'],
            $_POST['end_day']
        ]);

        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }

    if(isset($_POST['update_period'])){

        $stmt = $pdo->prepare("
            UPDATE peak_periods SET

            start_month = ?,
            start_day = ?,
            end_month = ?,
            end_day = ?

            WHERE id = ?
        ");

        $stmt->execute([

            $_POST['start_month'],
            $_POST['start_day'],
            $_POST['end_month'],
            $_POST['end_day'],
            $_POST['id']
        ]);

        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }

    if(isset($_POST['delete_period'])){

        $stmt = $pdo->prepare("
            DELETE FROM peak_periods
            WHERE id = ?
        ");

        $stmt->execute([
            $_POST['id']
        ]);

        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
?>

<!DOCTYPE html>
<html lang="hu">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Időszakok kezelése</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>

            body{
                background:#f5f5f5;
                min-height:100vh;
                display:flex;
                flex-direction:column;
            }

            .login-wrapper{
                flex:1;
                display:flex;
                justify-content:center;
                align-items:center;
                padding:50px 15px;
            }

            .login-card{
                background:white;
                border-radius:25px;
                padding:40px;
                max-width:450px;
                width:100%;
            }

            .login-card h2{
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
                <a class="navbar-brand fw-bold" href="index.php">Vendégház.hu</a>

                <div class="ms-auto">
                    <?php if(isset($_SESSION['user_id'])): ?>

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

        <div class="container my-5">

            <h2 class="text-center mb-5">
            Kiemelt időszakok kezelése
            </h2>

            <div class="row">

                <div class="col-md-6">

                    <div class="card shadow p-4 pt-3">

                        <h3 class="mb-4">
                            Erdei Nyugalom Vendégház
                        </h3>

                        <form method="POST">

                            <input type="hidden" name="house_id" value="1">

                            <div class="row">

                                <div class="col">
                                    <label class="mb-2">Kezdés hónap</label>
                                    <input 
                                    type="number"
                                    name="start_month"
                                    class="form-control"
                                    min="1"
                                    max="12"
                                    placeholder="Hónap">
                                </div>

                                <div class="col">
                                    <label class="mb-2">Kezdés nap</label>
                                    <input 
                                    type="number"
                                    name="start_day"
                                    class="form-control"
                                    min="1"
                                    max="31"
                                    placeholder="Nap">
                                </div>
                            </div>

                            <div class="row mt-2">

                                <div class="col">
                                    <label class="mb-2">Vége hónap</label>
                                    <input 
                                    type="number"
                                    name="end_month"
                                    class="form-control"
                                    min="1"
                                    max="12"
                                    placeholder="Hónap">
                                </div>

                                <div class="col">
                                    <label class="mb-2">Vége nap</label>
                                    <input 
                                    type="number"
                                    name="end_day"
                                    class="form-control"
                                    min="1"
                                    max="31"
                                    placeholder="Nap">
                                </div>
                            </div>

                            <button 
                                name="add_period"
                                class="btn btn-success mt-2">
                                Új időszak
                            </button>
                        </form>
                        <hr>

                        <?php foreach($house1_periods as $period): ?>
                        
                            <div class="border rounded p-3 mb-2">

                                <form method="post">
                                    <input type="hidden" name="id" value="<?= $period['id'] ?>">
                                    <div class="col">
                                        <label class="form-label">Kezdő dátum</label>
                                        <div class="input-group">

                                            <input 
                                            type="number"
                                            name="start_month"
                                            class="form-control"
                                            min="1"
                                            max="12"
                                            placeholder="Hónap"
                                            value="<?= $period['start_month'] ?>">

                                            <span class="input-group-text">.</span>

                                            <input 
                                            type="number"
                                            name="start_day"
                                            class="form-control"
                                            min="1"
                                            max="31"
                                            placeholder="Nap"
                                            value="<?= $period['start_day'] ?>">

                                        </div>
                                    </div>

                                    <div class="col mt-2">
                                        <label class="form-label">Vég dátum</label>
                                        <div class="input-group">

                                            <input 
                                            type="number"
                                            name="end_month"
                                            class="form-control"
                                            min="1"
                                            max="12"
                                            placeholder="Hónap"
                                            value="<?= $period['end_month'] ?>">

                                            <span class="input-group-text">.</span>

                                            <input 
                                            type="number"
                                            name="end_day"
                                            class="form-control"
                                            min="1"
                                            max="31"
                                            placeholder="Nap"
                                            value="<?= $period['end_day'] ?>">

                                        </div>
                                    </div>

                                    <button 
                                        type="submit"
                                        name="update_period"
                                        class="btn btn-warning mt-2">
                                        Mentés
                                    </button>


                                    <button 
                                        type="submit"
                                        name="delete_period"
                                        class="btn btn-danger mt-2"
                                        onclick="return confirm('Biztos törlöd?')">
                                        Törlés
                                    </button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="col-md-6">

                    <div class="card shadow p-4 pt-3">

                        <h3 class="mb-4">
                            Panoráma Liget Vendégház
                        </h3>
                        
                        <form method="POST">

                            <input type="hidden" name="house_id" value="1">

                            <div class="row">

                                <div class="col">
                                    <label class="mb-2">Kezdés hónap</label>
                                    <input 
                                    type="number"
                                    name="start_month"
                                    class="form-control"
                                    min="1"
                                    max="12"
                                    placeholder="Hónap">
                                </div>

                                <div class="col">
                                    <label class="mb-2">Kezdés nap</label>
                                    <input 
                                    type="number"
                                    name="start_day"
                                    class="form-control"
                                    min="1"
                                    max="31"
                                    placeholder="Nap">
                                </div>
                            </div>

                            <div class="row mt-2">

                                <div class="col">
                                    <label class="mb-2">Vége hónap</label>
                                    <input 
                                    type="number"
                                    name="end_month"
                                    class="form-control"
                                    min="1"
                                    max="12"
                                    placeholder="Hónap">
                                </div>

                                <div class="col">
                                    <label class="mb-2">Vége nap</label>
                                    <input 
                                    type="number"
                                    name="end_day"
                                    class="form-control"
                                    min="1"
                                    max="31"
                                    placeholder="nap">
                                </div>
                            </div>

                            <button 
                                name="add_period"
                                class="btn btn-success mt-2">
                                Új időszak
                            </button>
                        </form>

                        <hr>

                        <?php foreach($house2_periods as $period): ?>
                            
                            <div class="border rounded p-3 mb-2">

                                <form method="post">
                                    <input type="hidden" name="id" value="<?= $period['id'] ?>">
                                    <div class="col">
                                        <label class="form-label mb-2">Kezdő dátum</label>
                                        <div class="input-group">

                                            <input 
                                            type="number"
                                            name="start_month"
                                            class="form-control"
                                            min="1"
                                            max="12"
                                            placeholder="Hónap"
                                            value="<?= $period['start_month'] ?>">

                                            <span class="input-group-text">.</span>

                                            <input 
                                            type="number"
                                            name="start_day"
                                            class="form-control"
                                            min="1"
                                            max="31"
                                            placeholder="Nap"
                                            value="<?= $period['start_day'] ?>">
                                        </div>
                                    </div>

                                    <div class="col mt-2">
                                        <label class="form-label">Vég dátum</label>
                                        <div class="input-group">

                                            <input 
                                            type="number"
                                            name="end_month"
                                            class="form-control"
                                            min="1"
                                            max="12"
                                            placeholder="Hónap"
                                            value="<?= $period['end_month'] ?>">

                                            <span class="input-group-text">.</span>

                                            <input 
                                            type="number"
                                            name="end_day"
                                            class="form-control"
                                            min="1"
                                            max="31"
                                            placeholder="Nap"
                                            value="<?= $period['end_day'] ?>">
                                        </div>
                                    </div>

                                    <button 
                                        type="submit"
                                        name="update_period"
                                        class="btn btn-warning mt-2">
                                        Mentés
                                    </button>

                                    <button 
                                        type="submit"
                                        name="delete_period"
                                        class="btn btn-danger mt-2"
                                        onclick="return confirm('Biztos törlöd?')">
                                        Törlés
                                    </button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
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