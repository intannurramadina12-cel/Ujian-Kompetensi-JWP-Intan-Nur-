<?php 
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Sistem Akademik Pink</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --main-pink: #ff85a1;
            --dark-pink: #ff477e;
            --soft-pink: #ffccd5;
            --bg-pink: #fff5f7;
            --text-color: #5d4a4e;
        }

        body {
            background-color: var(--bg-pink);
            font-family: 'Quicksand', sans-serif;
            color: var(--text-color);
            margin: 0;
            padding: 0;
        }

        /* NAVBAR - Solid & Clean */
        .navbar {
            background-color: var(--main-pink);
            padding: 18px 0;
            border-bottom: 5px solid var(--soft-pink);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
            letter-spacing: 1px;
        }

        .user-greet {
            background: rgba(255, 255, 255, 0.2);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
        }

        /* HEADER SECTION */
        .header-section {
            margin-top: 50px;
            margin-bottom: 40px;
        }

        .header-section h2 {
            font-weight: 700;
            color: var(--dark-pink);
            margin-bottom: 10px;
        }

        .line-accent {
            width: 60px;
            height: 6px;
            background: var(--main-pink);
            margin: 0 auto;
            border-radius: 10px;
        }

        /* MENU CARDS - Flat Style */
        .menu-item {
            background: #ffffff;
            border: 3px solid var(--soft-pink);
            border-radius: 24px;
            padding: 35px 20px;
            text-align: center;
            transition: all 0.2s ease-in-out;