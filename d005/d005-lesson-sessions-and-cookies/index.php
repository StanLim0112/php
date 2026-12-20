<?php

session_start();

$action = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
    }
}

if ($action === 'short') {
    $_SESSION['practice_target'] = 15;
    header('Location: index.php');
    exit;
} elseif ($action === 'long') {
    $_SESSION['practice_target'] = 30;
    header('Location: index.php');
    exit;
}

if ($action === 'clear') {
    unset($_SESSION['practice_target']);
    header('Location: index.php');
    exit;
}

// Challenge
if ($action === 'switch') {
    if (isset($_SESSION['practice_target']) && $_SESSION['practice_target'] === 15) {
        $_SESSION['practice_target'] = 30;
    } else {
        $_SESSION['practice_target'] = 15;
    }
    header('Location: index.php');
    exit;
}

$practiceTarget = 0;
if (isset($_SESSION['practice_target'])) {
    $practiceTarget = $_SESSION['practice_target'];
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Practice target</title>
  </head>
  <body>
    <h1>Practice target</h1>
    <p>Practice target: <?= $practiceTarget ?> minutes</p>

    <form method="post">
      <button name="action" value="short">Save 15 minutes</button>
      <button name="action" value="long">Save 30 minutes</button>
      <button name="action" value="clear">Clear</button>
      <!-- Challenge -->
      <button name="action" value="switch">Switch</button>
    </form>
  </body>
</html>
