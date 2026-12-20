<?php

$message = 'Choose a group and send the form.';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['group'])) {
        $group = $_POST['group'];
    } else {
        $group = '';
    }

    if ($group === 'beginners') {
        $message = 'You joined the beginners group.';
    } elseif ($group === 'project') {
        $message = 'You joined the project group.';
    } else {
        $message = 'Choose a group from the list.';
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Saturday groups</title>
</head>

<body>
    <h1>Saturday groups</h1>

    <form method="post">
        <!-- Radio Button -->
        <p>Group</p>

        <input id="group-beginners" type="radio" name="group" value="beginners">
        <label for="group-beginners">Beginners</label>

        <input id="group-project" type="radio" name="group" value="project">
        <label for="group-project">Project</label>

        <button type="submit">Join</button>


        <!-- Select type (Remained for my own understanding-->
        <!-- <label for="group">Group</label>
        <select id="group" name="group">
            <option value="">Choose a group</option>
            <option value="beginners">Beginners</option>
            <option value="project">Project</option>
        </select> -->
    </form>


    <p><?= $message ?></p>
</body>

</html>