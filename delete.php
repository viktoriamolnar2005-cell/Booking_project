<?php
    session_start();
    require 'db.php';

    if(!isset($_SESSION['admin'])){
        header("Location: index.php");
        exit;
    }

    if($_SERVER["REQUEST_METHOD"] === "POST") {

        if(isset($_POST['id'])) {

            $id = (int) $_POST['id'];

            $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = :id");
            $stmt->execute([
                ':id' => $id
            ]);
        }
    }

    header("Location: admin.php?deleted=1");
    exit;
?>