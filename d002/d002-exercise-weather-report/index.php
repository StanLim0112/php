<?php

// True or false test
$weatherAvailable = true;
// $weatherAvailable = false;

// I know it says to change back but I wanna keep it this way for future reference
// Temperature test
// $temperature = 24;
// $temperature = 32;
// $temperature = 30;
// $temperature = 24;
// $temperature = 20;
// $temperature = 19;
// $temperature = 12;

// Extra rules
// $temperature = 5;
// $temperature = 0;
// $temperature = -1;
$temperature = -12;

?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Weather report</title>
</head>

<body>
  <main>
    <h1>Weather report</h1>

    <?php if (!$weatherAvailable): ?>
      <p>Weather data is unavailable.</p>
    <?php else: ?>
      <p>Temperature: <?= $temperature ?> degrees</p>

      <?php if ($temperature >= 30): ?>
        <p>Hot</p>
      <?php elseif ($temperature >= 20): ?>
        <p>Warm</p>
      <?php elseif ($temperature >= 0): ?>
        <p>Cool</p>
      <?php else: ?>
        <p>Freezing</p>
      <?php endif; ?>
    <?php endif; ?>
  </main>
</body>

</html>