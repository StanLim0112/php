<?php

$favourites = [
  'Accessible HTML',
  'Responsive CSS',
  'Small JavaScript interactions',
];

// Added PHP functions
// $favourites = [
//   'Accessible HTML',
//   'Responsive CSS',
//   'Small JavaScript interactions',
//   'PHP functions',
// ];

// Empty test
// $favourites = [];

// Extra rule
$isPublic = true;
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Favourite web topics</title>
</head>

<body>
  <main>
    <h1>Favourite web topics</h1>

    <?php if (!$isPublic): ?>
      <p>This list is private.</p>
    <?php else: ?>
      <?php if ($favourites === []): ?>
        <p>No favourites yet.</p>
      <?php else: ?>
        <ul>
          <?php foreach ($favourites as $favourite): ?>
            <li><?= $favourite ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    <?php endif; ?>
  </main>
</body>

</html>