<?php
    session_start();
    require 'db.php';

    $stmt = $pdo->query("SELECT * FROM houses WHERE id IN (1, 2)");
    $houses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (
        isset($_SESSION['admin']) &&
        $_SESSION['admin'] === true &&
        isset($_POST['save_content'])
    ) {

        $imagePath = null;

        if (
        isset($_FILES['index_img']) &&
        $_FILES['index_img']['error'] === UPLOAD_ERR_OK
    ) {

        $uploadDir = __DIR__ . "/assets/house1/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $extension = strtolower(pathinfo($_FILES['index_img']['name'], PATHINFO_EXTENSION));

        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($extension, $allowed)) {

            $originalName = pathinfo($_FILES['index_img']['name'], PATHINFO_FILENAME);

            $originalName = preg_replace('/[^a-zA-Z0-9_-]/', '', $originalName);

            $timestamp = time();

            $date = date("Ymd-His");

            $filename = $timestamp . "_" . $originalName . "_index_img." . $extension;

            move_uploaded_file(
                $_FILES['index_img']['tmp_name'],
                $uploadDir . $filename
            );

            $imagePath = "assets/house1/" . $filename;
        }
    }

        if ($imagePath !== null) {

            $sql = "UPDATE houses SET
                        title = :title,
                        title_text = :title_text,
                        index_img = :index_img
                    WHERE id = 1";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':title' => $_POST['title'],
                ':title_text' => $_POST['title_text'],
                ':index_img' => $imagePath
            ]);

        } else {

            $sql = "UPDATE houses SET
                        title = :title,
                        title_text = :title_text
                    WHERE id = 1";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':title' => $_POST['title'],
                ':title_text' => $_POST['title_text']
            ]);
        }

        header("Location: index.php");
        exit;
    }

    if (
        isset($_SESSION['admin']) &&
        $_SESSION['admin'] === true &&
        isset($_POST['save_content1'])
    ) {

        $imagePath = null;

        if (
        isset($_FILES['index_img']) &&
        $_FILES['index_img']['error'] === UPLOAD_ERR_OK
    ) {

        $uploadDir = __DIR__ . "/assets/house2/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $extension = strtolower(pathinfo($_FILES['index_img']['name'], PATHINFO_EXTENSION));

        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($extension, $allowed)) {

            $originalName = pathinfo($_FILES['index_img']['name'], PATHINFO_FILENAME);

            $originalName = preg_replace('/[^a-zA-Z0-9_-]/', '', $originalName);

            $timestamp = time();

            $date = date("Ymd-His");

            $filename = $timestamp . "_" . $originalName . "_index_img." . $extension;

            move_uploaded_file(
                $_FILES['index_img']['tmp_name'],
                $uploadDir . $filename
            );

            $imagePath = "assets/house2/" . $filename;
        }
    }

        if ($imagePath !== null) {

            $sql = "UPDATE houses SET
                        title = :title,
                        title_text = :title_text,
                        index_img = :index_img
                    WHERE id = 2";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':title' => $_POST['title'],
                ':title_text' => $_POST['title_text'],
                ':index_img' => $imagePath
            ]);

        } else {

            $sql = "UPDATE houses SET
                        title = :title,
                        title_text = :title_text
                    WHERE id = 2";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':title' => $_POST['title'],
                ':title_text' => $_POST['title_text']
            ]);
        }

        header("Location: index.php");
        exit;
    }

?>

<!DOCTYPE html>
<html lang="hu">
    <head>
        <meta charset="UTF-8">
        <title>Vendégház.hu</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <link rel="stylesheet" href="style.css">

        <style>
            body{
                background-color:#f5f5f5;
            }

            .hero{
                height:400px;
                position:relative;
            }

            .hero::before{
                content:"";
                position:absolute;
                inset:0;
                background:rgba(0,0,0,0.4);
            }

            .search-box{
                position:relative;
                z-index:2;
                background:white;
                padding:20px;
                border-radius:15px;
                margin-top:120px;
            }

            .house-card{
                border:none;
                border-radius:20px;
                overflow:hidden;
                transition:0.3s;
                height:100%;
            }

            .house-card:hover{
                transform:translateY(-5px);
            }

            .house-card img{
                height:320px;
                object-fit:cover;
            }

            .house-content{
                padding:25px;
            }

            .house-content h3{
                font-weight:bold;
                margin-bottom:15px;
            }

            .house-content p{
                color:#666;
                line-height:1.7;
            }
            .success-popup{
                position: fixed;
                top: 20px;
                left: 50%;
                transform: translateX(-50%);

                background: #198754;
                color: white;

                padding: 15px 30px;
                border-radius: 12px;

                font-size: 18px;
                font-weight: 600;

                box-shadow: 0 10px 25px rgba(0,0,0,0.15);

                z-index: 9999;

                animation: slideDown 0.3s ease;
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
            @keyframes fadeIn {
                from { opacity: 0; transform: translate(-50%, -60%); }
                to { opacity: 1; transform: translate(-50%, -50%); }
            }

            footer p{
                margin-bottom:6px;
            }
        </style>
    </head>
    <body>
        <?php if(isset($_GET['success'])): ?>

        <div class="success-popup">
            ✔ Foglalás sikeresen rögzítve!
        </div>

        <?php endif; ?>

        <!-- NAVBAR -->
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

        <section class="container-fluid py-5">
            <div class="row g-4 px-4">

                <div class="col-lg-6">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="card shadow-lg house-card">
                            <img src="<?= htmlspecialchars($houses[0]['index_img']) ?>" alt="Vendégház">

                                <?php if(isset($_SESSION['admin'])): ?>
                                    <div class="p-3 pb-0">
                                        <input
                                            type="file"
                                            name="index_img"
                                            class="form-control"
                                            accept="image/jpeg,image/png,image/webp,image/gif">
                                    </div>
                                <?php endif; ?>

                            <div class="house-content">
                                <?php if(isset($_SESSION['admin'])): ?>
                                    <input
                                        type="text"
                                        name="title"
                                        class="form-control mb-3"
                                        value="<?= htmlspecialchars($houses[0]['title']) ?>"
                                    >

                                    <textarea
                                    name="title_text"
                                    class="form-control"
                                    rows="8"
                                    ><?= (htmlspecialchars($houses[0]['title_text'])) ?></textarea>

                                <?php else: ?>

                                    <h3><?= htmlspecialchars($houses[0]['title']) ?></h3>
                                    
                                    <p><?=  nl2br(htmlspecialchars($houses[0]['title_text'])) ?></p>

                            <?php endif; ?>

                                <div class="mt-3 d-flex gap-2">

                                    <a href="house.php" class="btn btn-success px-4">
                                        Vendégházról bővebben
                                    </a>

                                    <?php if(isset($_SESSION['admin'])): ?>
                                        <button type="submit" name="save_content" class="btn btn-warning">
                                            Mentés
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="col-lg-6">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="card shadow-lg house-card">
                            <img src="<?= htmlspecialchars($houses[1]['index_img']) ?>" alt="Vendégház">

                                <?php if(isset($_SESSION['admin'])): ?>
                                    <div class="p-3 pb-0">
                                        <input
                                            type="file"
                                            name="index_img"
                                            class="form-control"
                                            accept="image/jpeg,image/png,image/webp,image/gif">
                                    </div>
                                <?php endif; ?>

                            <div class="house-content">
                                <?php if(isset($_SESSION['admin'])): ?>
                                    <input
                                        type="text"
                                        name="title"
                                        class="form-control mb-3"
                                        value="<?= htmlspecialchars($houses[1]['title']) ?>"
                                    >

                                    <textarea
                                    name="title_text"
                                    class="form-control"
                                    rows="8"
                                    ><?= htmlspecialchars($houses[1]['title_text']) ?></textarea>

                                <?php else: ?>

                                    <h3><?= htmlspecialchars($houses[1]['title']) ?></h3>

                                    <p><?= nl2br(htmlspecialchars($houses[1]['title_text'])) ?></p>

                                <?php endif; ?>

                                <div class="mt-3 d-flex gap-2">

                                    <a href="house2.php" class="btn btn-success px-4">
                                        Vendégházról bővebben
                                    </a>

                                    <?php if(isset($_SESSION['admin'])): ?>
                                        <button type="submit" name="save_content1" class="btn btn-warning">
                                            Mentés
                                        </button>
                                    <?php endif; ?>

                                </div>
                            </div>
                        </div>
                    </form>
                </div>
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
        </footer>

        <div class="footer-bottom">
            <div class="container">
                <div class="footer-links">
                    <span>Copyright © <?php echo date('Y'); ?> Vendégház.hu</span>
                    <a href="booking_cancel.php">Lemondás</a>
                    <a href="info.php#lemondas">Lemondási feltételek</a>
                    <?php if (isset($_SESSION['admin']) && $_SESSION['admin'] === true): ?>
                        <span>Fiókom</span>
                    <?php else: ?>
                        <a href="login.php">Fiókom</a>
                    <?php endif; ?>
                    <span>Publikáta: Molnár WebDesign</span>
                </div>
            </div>
        </div>
    </body>
</html>
