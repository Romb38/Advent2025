<?php
date_default_timezone_set('Europe/Paris');

$availableDay = 3;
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
  <title>Jour #3</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <img src="./hildegarde.png" alt="Hildegarde" />
  <div class="content">
    <h3>Jour #3</h3>
    <p><em>Rodolphe fait maintenant route avec vous !</em></p>
    <p>
      Parfait, en route pour le grand Pôle pour la suite de nos aventures ! Puisque le voyage sera long, permettez moi de
      vous soumettre une énigme pour la suite du trajet :
    </p>
    <p>--------------------------</p>
    <p>
      La brume s’étend sur les chemins oubliés, <br />
      Clé des mystères que le temps a cachés, <br />
      Que chaque pas vous guide vers l’inconnu, <br />
      Vous tenez entre vos mains ce fil ténu,<br />
      Cherchez dans l’ombre ce qui brille sans bruit, <br />
      Est le secret que nul ne devine tout de suite, <br />
      Vingt portes s’ouvrent quand votre esprit s’éveille. <br />
    </p>
    <p style="text-align: right;"><em>source : Internet</em></p>
        <p>--------------------------</p>
    <br />
    <p>3/12/2025 - <em>Hildegarde</em> </p>

    <div>
      <input type="text" id="cityInput" placeholder="Quel est la réponse de l'énigme ?" />
      <button onclick="checkCity()">Vérifier</button>
      <div class="result" id="result"></div>
    </div>
  </div>

  <script>
    function checkCity() {
      const correctCity = "Vingt";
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
