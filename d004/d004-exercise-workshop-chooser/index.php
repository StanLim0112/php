<?php

// What is this variable for as it came in the starter file
$selectedWorkshop = '';


$message = 'Choose a workshop and submit the form.';
$secondMessage = '';

// TODO: Handle the submitted workshop using the exercise's request rules.
// Choose a fixed response message for each allowed or rejected choice.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['workshop'])) {
    $workshop = $_POST['workshop'];
  } else {
    $workshop = '';
  }

  if ($workshop === 'layout') {
    $message = 'Layout workshop selected.';
  } elseif ($workshop === 'accessibility') {
    $message = 'Accessibility workshop selected.';
    // Extra rule
    $secondMessage = 'Bring headphones for the screen reader practice.';
  } elseif ($workshop === 'testing') {
    // Extra rule
    $message = 'Testing workshop selected.';
  } else {
    $message = 'Choose a listed workshop.';
  }
}


?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Workshop chooser</title>
</head>

<body>
  <main>
    <h1>Workshop chooser</h1>

    <form method="post">
      <label for="workshop">Workshop</label>
      <select id="workshop" name="workshop">
        <option value="">Choose a workshop</option>
        <option value="layout">Layout</option>
        <option value="accessibility">Accessibility</option>
        <!-- Extra rule -->
        <option value="testing">Testing</option>
      </select>

      <button type="submit">Choose</button>
    </form>

    <p><?= $message ?></p>
    <!-- This section checks if the string is empty or not, if yes = no message, if no = message -->
    <?php if ($secondMessage !== ''): ?>
      <p><?= $secondMessage ?></p>
    <?php endif ?>
  </main>
</body>

</html>