<?php
date_default_timezone_set('Europe/Paris');

$availableDay = 2;
$availableMonth = 12;
$availableYear = 2025;
$available_from = strtotime("$availableYear-$availableMonth-$availableDay");

$now = time();

if ($now < $available_from) {
    header('HTTP/1.1 403 Forbidden');
    echo "<!DOCTYPE html>
\t\t<html lang='fr'>
\t\t<head>
\t\t<meta charset='UTF-8'>
\t\t<title>Accès refusé</title>
\t\t</head>
\t\t<body>
\t\t</body>
\t\t</html>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jour #2</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <img src="./hildegarde.png" alt="Hildegarde" />
    <div class="content">
        <h3>Jour #2</h3>
        <p>
            Maintenant que nous sommes rendus à Joulupukin Pajakylä, nous devons trouver un reine un peu spécial pour nous déplacer le jour de Noël.
        </p>
        <p>
            Je crois que je n'ai pas à vous rappeler son nom, n'es-ce pas ?
        </p>
        <br />
        <p>2/12/2025 - <em>Hildegarde</em> </p>

        <div>
            <input type="text" id="cityInput" placeholder="Entrez le nom de ce fameux renne" />
            <button onclick="checkCity()">Vérifier</button>
            <div class="result" id="result"></div>
        </div>
    </div>

    <script>
        function checkCity() {
            const correctCity = "Rodolphe";
            const userInput = document.getElementById("cityInput").value.trim();

            const resultDiv = document.getElementById("result");
            if (userInput === correctCity) {
                resultDiv.textContent = "✅ Correct !";
                resultDiv.style.color = "lightgreen";
            } else {
                resultDiv.textContent = "❌ Faux, essayez encore.";
                resultDiv.style.color = "red";
            }
        }
    </script>
</body>
<footer>
    <a href="/avent/">Retour au calendrier</a>
</footer>

</html>
