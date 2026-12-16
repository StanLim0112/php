<?php

// TODO: Declare $eventTitle with 'Community code hour'.
$eventTitle = 'Community code hour';
// TODO: Declare $topic with 'Building pages with PHP'.
$topic = 'Building pages with PHP';
// TODO: Declare $durationMinutes with 30.
$durationMinutes = 30;

// Extra rules
$room = 'Lab 3';
$breakMinutes = 10;

?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $eventTitle ?></title>
</head>

<body>
  <main>
    <article>
      <h1><?= $eventTitle ?> in <?= $room ?></h1>
      <p>Topic: <?= $topic ?></p>
      <p>Room: <?= $room ?></p>
      <p>Length: <?= $durationMinutes ?> minutes, with a <?= $breakMinutes ?> minute break.</p>
    </article>
  </main>
</body>

</html>