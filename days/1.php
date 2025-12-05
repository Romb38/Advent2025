<?php
date_default_timezone_set('Europe/Paris');

$availableDay = 1;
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
  <title>Jour #1</title>
  <link rel="stylesheet" href="./style.css">
</head>

<body>
  <img src="./hildegarde.png" alt="Hildegarde" />
  <div class="content">
    <h3>Jour #1</h3>
    <p>
      Vous voilà enfin ! Nous avons tant à préparer pour cette fin d'année et vous vous jouez, je vous retiens vous et vos cachettes farfelues.
    </p>
    <p>
      Pour rattraper vos sottises en ce premier jour de décembre, nous devons nous rendre dans une ville située ici :
    </p>
    <p>
      <em>66° 33′ 02″ N, 25° 53′ 22″ E</em>
    </p>
    <br />
    <p>1/12/2025 - <em>Hildegarde</em> </p>

    <!-- Champ texte pour la ville -->
    <div>
      <input type="text" id="cityInput" placeholder="Entrez le nom de la ville" />
      <button onclick="checkCity()">Vérifier</button>
      <div class="result" id="result"></div>
    </div>
  </div>

  <script>
    function checkCity() {
      const correctCity = "Joulupukin Pajakylä";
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
