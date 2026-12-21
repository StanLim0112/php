<?php

// For COOKIE, dont need to include session (Left for future reference)
// session_start();

// Extra rule variable for 30 days
$thirtyDays = 60 * 60 * 24 * 30; // 2,592,000 seconds

$action = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
    }
}

if ($action === 'light') {
    // TODO: Set theme_preference to light for one hour with path /.
    setcookie('theme_preference', 'light', time() + $thirtyDays, '/');
    header('Location: index.php');
    exit;
}

if ($action === 'dark') {
    // TODO: Set theme_preference to dark for one hour with path /.
    setcookie('theme_preference', 'dark', time() + $thirtyDays, '/');
    header('Location: index.php');
    exit;
}

if ($action === 'clear') {
    // TODO: Expire theme_preference with the same path /.
    setcookie('theme_preference', '', time() - 3600, '/');
    header('Location: index.php');
    exit;
}

// Extra rule
if ($action === 'contrast') {
    setcookie('theme_preference', 'contrast', time() + $thirtyDays, '/');
    header('Location: index.php');
    exit;
}

$savedTheme = '';
if (isset($_COOKIE['theme_preference'])) {
    if ($_COOKIE['theme_preference'] === 'light') {
        $savedTheme = 'light';
    } elseif ($_COOKIE['theme_preference'] === 'dark') {
        $savedTheme = 'dark';
    } elseif ($_COOKIE['theme_preference'] === 'contrast') {
        $savedTheme = 'contrast';
    }
}

$message = 'No saved theme preference.';
if ($savedTheme === 'light') {
    $message = 'Light theme preference saved.';
} elseif ($savedTheme === 'dark') {
    $message = 'Dark theme preference saved.';
} elseif ($savedTheme === 'contrast') {
    $message = 'High contrast theme preference saved.';
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cookie preference extension</title>
  </head>
  <body>
    <main>
      <h1>Cookie preference extension</h1>
      <p><?= $message ?></p>

      <form method="post">
        <button name="action" value="light">Save light</button>
        <button name="action" value="dark">Save dark</button>
        <button name="action" value="clear">Clear</button>
        <!-- Extra rule -->
        <button name="action" value="contrast">Save high contrast</button>
      </form>
    </main>
  </body>
</html>
