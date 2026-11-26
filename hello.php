<!DOCTYPE html>
<html lang="fi">
<head>
  <meta charset="UTF-8">
  <title>PHP-harjoitus</title>
</head>
<body>

  <h1>Ensimmäinen PHP-sivuni</h1>
  <p>Tekstiä.</p>

 
  <p>
    <?php
      $kayttaja = "Niko";
      echo "Hei " . htmlspecialchars($kayttaja) . "! Tervetuloa PalauteAppiin.";
    ?>
  </p>

  <h2>esittäytyminen</h2>
  <p>
    <?php
      $etunimi = "Niko";
      $kotikaupunki = "Pietarsaari";
      $ika = 17;
      echo "Olen " . htmlspecialchars($etunimi) . ", olen " . $ika . "-vuotias ja asun " . htmlspecialchars($kotikaupunki) . "ssa.";
    ?>
  </p>

  <h2>harjoitus</h2>
  <p>
    <?php
      $pisteet = 7;
      if ($pisteet >= 9) {
        echo "Erinomainen!";
      } elseif ($pisteet >= 5) {
        echo "Hyvä!";
      } else {
        echo "Harjoittele lisää.";
      }
    ?>
  </p>

</body>
</html>
