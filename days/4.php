<?php
date_default_timezone_set('Europe/Paris');

$availableDay = 4;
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
  <title>Jour #4</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <img src="./hildegarde.png" alt="Hildegarde" />
  <div class="content">
    <h3>Jour #4</h3>
    <p>
      <em>En relevant la tête de ce poème qui vous as occupé tout le voyage, vous vous rendez comptes que les rues verglacées de la Laponie ont laissée place
        à une douce plaine recouverte de givre</em>
    </p>
    <p>"Enfin nous voilà arrivé !" s'exclama <b>Hildegarde</b> "C'est ici que vous et moi allons passer les quelques prochains jours, à préparer les fête !"
    <p>
      <em>
        En prenant plus en détails votre entourage, vous pouvez voir vingt maisons toutes très différentes. Vous pouvez en voir certaines en briques, d'autre en métal
        tandis que certaine ont l'air faites dans des matériaux beaucoup plus diverse tels que des nuages ou encore des lianes verdoyantes
      </em>
    </p>
    <p>
      "Votre rôle ici sera de rendre visite a chaqun des habitants de ce pays afin de s'assurer de leurs présence pour les fêtes, il faudra également répondre a leur demandes
      si toutefois ils en ont" continue <b>Hildegarde</b> "Rodolphe vous accompagnera, durant ce temps, je serais dans mes quartiers pour organiser les troupes pour le grand jour"
    </p>
    <p><em>Hildegarde vous tends une enveloppe avec un cachet en cire rouge</em></p>
    <p>Voici la première maison que vous devrez visiter, je vous souhaite de réussir</p>
    <p><em>En ouvrant l'enveloppe, vous remarquer qu'évidemment, Hildegarde n'a pas écrit clairement la consigne, mais à la place vous trouver ceci : </em></p>
    <p>En minuscule</p>
    <p><a href="https://candide.bnf.fr/candide.pdf"> https://candide.bnf.fr/candide.pdf</a></p>
    <p>p35/P4/l7/m5</p>
    <p>p72/P5/l10/m5</p>
    <p>p9/P3/l10/m5</p>
    <p>p47/P4/l2/m2</p>
    <p>A vous de reformer le nom d'un personnage célèbre accompagné de sa montre a gousset</p>
    </br>
    <p>4/12/2025 - <em>Hildegarde</em> </p>

    <div>
      <input type="text" id="cityInput" placeholder="Quel est ce personnage ?" />
      <button onclick="checkCity()">Vérifier</button>
      <div class="result" id="result"></div>
    </div>
  </div>

  <script>
    function checkCity() {
      const correctCity = "le lapin blanc";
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
