<?php

$placesLeft = 5;
$sessions = [
    'Warm-up quiz',
    'Arrays and loops',
    'Lunch break',
    'Pair programming',
];

?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Saturday coding club</title>
</head>

<body>
    <h1>Saturday coding club</h1>

    <?php if ($placesLeft === 0): ?>
        <p>This meeting is full.</p>
    <?php elseif ($placesLeft <= 3): ?>
        <p>Only a few places left.</p>
    <?php else: ?>
        <p><?= $placesLeft ?> places left.</p>
    <?php endif; ?>

    <h2>Programme</h2>
    <?php if ($sessions === []): ?>
        <p>The programme is not ready yet.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($sessions as $session): ?>
                <?php if ($session === 'Lunch break'): ?>
                    <li><em><?= $session ?></em></li>
                <?php else: ?>
                    <li><?= $session ?></li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>

</html>