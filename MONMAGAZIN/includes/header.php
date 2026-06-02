<?php
$theme_actuel = $_COOKIE['theme'] ?? 'clair';
$prenom_visiteur = $_COOKIE['prenom'] ?? '';

$est_connecte = isset($_SESSION['user']);
$user_session = $est_connecte ? $_SESSION['user'] : null;

$body_class = ($theme_actuel === 'sombre') ? 'bg-dark text-light' : 'bg-light text-dark';
$navbar_class = ($theme_actuel === 'sombre') ? 'navbar-dark bg-dark' : 'navbar-dark bg-dark';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MonMagaza - Tech Store</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FONT MODERNE -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            transition: all .3s ease;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .08);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .navbar {
            backdrop-filter: blur(10px);
        }

        .btn {
            border-radius: 10px;
        }

        .table {
            border-radius: 12px;
            overflow: hidden;
        }

        .bg-dark .card {
            background: #2b3035 !important;
            color: white !important;
        }

        .bg-dark .table {
            color: white !important;
        }

        .bg-dark .text-muted {
            color: #c7c7c7 !important;
        }

        .bg-dark .form-control,
        .bg-dark .form-select {
            background: #343a40 !important;
            color: white !important;
            border-color: #555;
        }

        .card {
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .btn {
            border-radius: 10px;
            padding: 10px;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px;
        }
    </style>

</head>

<body class="<?= $body_class ?>">

    <nav class="navbar navbar-expand-lg <?= $navbar_class ?> shadow-sm mb-4">
        <div class="container">

            <a class="navbar-brand fw-bold" href="index.php?page=accueil">
                🚀 MonMagaza
            </a>

            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">

                    <?php foreach (getNavLinks() as $k => $v): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= activeClass($k) ?>" href="index.php?page=<?= $k ?>">
                                <?= $v ?>
                            </a>
                        </li>
                    <?php endforeach; ?>

                </ul>
            </div>

        </div>
    </nav>

    <div class="container" style="min-height:75vh;">