<?php
// Forcer le fuseau horaire pour que PHP utilise la même heure que le serveur
date_default_timezone_set('Europe/Paris');

$totalDays = 24;

$today      = new DateTime();
$startAvent = new DateTime("2025-12-01");

// On ne garde que la date pour comparer correctement
$today->setTime(0, 0, 0);
$startAvent->setTime(0, 0, 0);

// Vérifie si le calendrier doit être ouvert
$calendarOpened = $today >= $startAvent;

// Jour actuel limité à 24
$currentDay = min((int)$today->format("d"), $totalDays);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Calendrier de l'Avent</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #121212;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        h1 {
            margin-top: 20px;
            margin-bottom: 40px;
        }

        ul {
            list-style: none;
            padding: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
        }

        li {
            width: 100px;
            height: 100px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 10px;
            background: #4CAF50;
            transition: transform 0.2s, background 0.2s;
        }

        li:hover {
            transform: scale(1.1);
        }

        li.future {
            background: #555555;
            cursor: not-allowed;
        }

        li a {
            color: white;
            text-decoration: none;
            font-size: 24px;
            font-weight: bold;
        }

        li.future a {
            pointer-events: none; /* désactive le clic */
            color: #ccc;
        }

        .message {
            font-size: 1.2em;
            margin-top: 50px;
            text-align: center;
        }

    </style>
</head>
<body>

<h1>Calendrier de l'Avent</h1>

<?php if (!$calendarOpened): ?>
    <div class="message">
        Le calendrier de l'Avent ouvrira le 1er décembre 2025 - A bientôt  :)
    </div>
<?php else: ?>
    <ul>
        <?php
        for ($day = 1; $day <= $totalDays; $day++) {
            if ($day <= $currentDay) {
                // Jour déjà disponible
                echo "<li><a href='days/$day.php'>$day</a></li>";
            } else {
                // Jour futur
                echo "<li class='future'><a href='#'>$day</a></li>";
            }
        }
        ?>
    </ul>
<?php endif; ?>

</body>
</html>

