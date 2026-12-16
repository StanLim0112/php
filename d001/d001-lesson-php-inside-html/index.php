<?php

$pageTitle = 'Friday study plan';
$durationMinutes = 60;
$topic = 'PHP inside HTML';
$contactEmail = 'saturday@example.com';

?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?= $pageTitle ?></title>
</head>

<body>
    <h1><?= $pageTitle ?></h1>
    <p>Topic: <?= $topic ?></p>
    <p>Length: <?= $durationMinutes ?> minutes</p>
    <p>Contact: <a href="mailto:<?= $contactEmail ?>"><?= $contactEmail ?></a></p>
</body>

</html>

