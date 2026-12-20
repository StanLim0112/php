<?php
session_start();
// TODO: Implement the session and request behavior in the exercise brief.
$action = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['action'])) {
    $action = $_POST['action'];
  }
}

if ($action === 'increment') {
  if (isset($_SESSION['check_ins'])) {
    $_SESSION['check_ins'] = $_SESSION['check_ins'] + 1;
  } else {
    $_SESSION['check_ins'] = 1;
  }
  header('Location: index.php');
  exit;
}

if ($action === 'clear') {
  unset($_SESSION['check_ins']);
  header('Location: index.php');
  exit;
}

// Extra rule (undo)
if ($action === 'undo') {
  if (isset($_SESSION['check_ins']) && $_SESSION['check_ins'] > 0) {
    $_SESSION['check_ins'] = $_SESSION['check_ins'] - 1;
  }
  header('Location: index.php');
  exit;
}

$checkIns = 0;
if (isset($_SESSION['check_ins'])) {
  $checkIns = $_SESSION['check_ins'];
}

// Replace the display fallback when saved state is available.
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Check-in counter</title>
</head>

<body>
  <main>
    <h1>Check-in counter</h1>
    <p>Check-ins: <?= $checkIns ?></p>

    <form method="post">
      <button name="action" value="increment">Complete one check-in</button>
      <button name="action" value="clear">Clear</button>
      <button name="action" value="undo">Undo one check-in</button>
    </form>
  </main>
</body>

</html>