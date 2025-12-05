<?php
date_default_timezone_set('Europe/Paris');

$availableDay = 5;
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
  <title>Jour #5</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <img src="./hildegarde.png" alt="Hildegarde" />
  <div class="content">
    <h3>Jour #5 - La maison du lapin blanc</h3>
    <p>
      <em>
        Un rapide coup d'oeuil autour de vous et vous trouvez facilement une butte de terre qui pourrait ressembler à un
        terrier de lapin. Le bruit d'horloge qui s'en échappe vous permet de vous assurer que vous prenez la bonne direction.
        Arrivé devant la porte, vous toquez faiblement avant qu'un petit rongeur a grandes oreilles portant un gilet bleu vous ouvre
      </em>
    </p>
    <p> "Bonjour ! Je peux vous aider ?" dit-il en tournant légerment la tête</p>
    <p>
      <em>
        Vous répondez que vous êtes là sur demande d'Hildegarde pour s'assurer de sa venue pour les fêtes et il se mets à trembler
      </em>
    </p>
    <p>
      "Les fêtes ? Déjà ? La patronne vous envoie me chercher ? Bon dieu, mais je ne vais jamais arriver à tout terminer à temps !"
    <p>
    <p>
      <em>
        Vous entendez Rodolphe laisser échapper un soupir amusé, comme si il avait l'habitude de la situation
      </em>
    </p>
    <p>
      "Écoutez, puisque vous êtes la, vous allez pouvoir m'aider, je cherche désepérement ma montre que j'ai posé quelque part, j'ai bien noté son emplacement sur ce bout de papier
      mais j'ai été retardé de deux lettre alors je ne peux plus le lire. Je vous promet que si vous la retrouvez, je serais présent pour les fêtes"
    </p>
    <p><em>Voici ce qui est écrit</em></p>
    <p>Cqnèac b'ylbmsgjjc, ry kmlrpc cqr bylq ry nmafc ! Lmrc jc "NMAFC"!</p>


    <p>5/12/2025 - <em>Le lapin blanc</em> </p>

    <div>
      <input type="text" id="cityInput" placeholder="Où est sa montre ?" />
      <button onclick="checkCity()">Vérifier</button>
      <div class="result" id="result"></div>
    </div>
  </div>

  <script>
    function checkCity() {
      const correctCity = "poche";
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
