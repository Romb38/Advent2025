<?php
date_default_timezone_set('Europe/Paris');

$availableDay = 6;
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
  <title>Jour #6</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <img src="./hildegarde.png" alt="Hildegarde" />
  <div class="content">
    <h3>Jour #6 - La maison d'une certaine magicienne</h3>
    <p>
      <em>
        Après avoir trouvé la montre dans sa poche, le lapin blanc vous envoie vers un arbre gigantesque proche de sa maison afin de continuer votre quête.
        Arrivé devant, vous n'avez même pas besoin de toquer avant qu'une dame d'un certain âge vous ouvre la porte.
      </em>
    </p>
    <p> "Enchanté, vous devez être le missionné d'Hildegarde" dit-elle "je suis Hécate, une magicienne de ce pays"</p>
    <p>
      <em>
        Vous lui serrez la main, et après une rapide carsse sur le museau de Rodolphe, elle se retourne vers vous
      </em>
    </p>
    <p>
      "Avant votre venue j'était en train de lire un grimoire, et j'ai trouvé un petit passage amusant. Voudriez vous le lire avant de passer à la maison suivante ? Je suis bien consciente
      du boulot que vous avez mais une pause, ca ne fait pas de mal"
    <p>
    <p>
      <em>
        Vous la suivez au coeur de son arbre-maison et arrivé devant un lutrin placé dans un coin du salon, sur celui-ci un livre indique les phrases suivantes :
      </em>
    </p>
    <p>--------------------------</p>
    <p><em>Infusion d’Essence</em></p>

    <p><em>Préparation</em></p>
    <p>Verser 25 gouttes de rosée d’aurore dans un chaudron d’argent afin d’ouvrir le passage entre les mondes.</p>
    <p>Ajouter les 7 feuilles de verveine lunaire puis les 7 grains de poussière de comète, et laisse les énergies se mêler.</p>
    <p>Déposer les 4 éclats d’écorce de chêne millénaire, symboles des racines d’Yggdrasil.</p>
    <p>Incorporer les 18 pétales de rose astrale en les laissant flotter à la surface.</p>
    <p>Souffler alors le seul souffle d’air ancien sur la préparation.</p>
    <p>Ajouter les 19 graines de sélénia nocturne et observe-les se dissoudre comme des étoiles dans l’eau.</p>
    <p>Laisser fondre les 9 fils de lumière en les déposant doucement dans le chaudron.</p>
    <p>Verser les 12 murmures d’eau de source en tournant autour du chaudron dans le sens des aiguilles d’une montre.</p>

    <p><em>Usage</em></p>
    <p>Lorsque la potion devient d’un vert irisé, elle est prête.</p>
    <p>--------------------------</p>
    <p>"Il s'avère que dans cette recette, se cache le nom de ma maison, vous arrivez à le voir ?"</p>
</body>

</html>
<p>6/12/2025 - <em>Hécate</em> </p>

<div>
  <input type="text" id="cityInput" placeholder="Quel est le nom de sa maison ?" />
  <button onclick="checkCity()">Vérifier</button>
  <div class="result" id="result"></div>
</div>
</div>

<script>
  function checkCity() {
    const correctCity = "Yggdrasil";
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
