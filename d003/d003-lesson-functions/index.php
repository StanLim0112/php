<?php

function calculate_total_minutes($warmupMinutes, $practiceMinutes)
{
    return $warmupMinutes + $practiceMinutes;
}

function calculate_minutes_left($totalMinutes, $usedMinutes)
{
    return $totalMinutes - $usedMinutes;
}

// Challenge
function calculate_places_left($capacity, $signedUp)
{
    $freePlaces = $capacity - $signedUp;

    if ($freePlaces < 0) {
        return 0;
    } else {
        return $freePlaces;
    }
}

$saturdayWarmup = 15;
$saturdayPractice = 45;
$saturdayTotal = calculate_total_minutes($saturdayWarmup, $saturdayPractice);

$wednesdayWarmup = 10;
$wednesdayPractice = 30;
$wednesdayTotal = calculate_total_minutes($wednesdayWarmup, $wednesdayPractice);

$openWarmup = 0;
$openPractice = 50;
$openTotal = calculate_total_minutes($openWarmup, $openPractice);
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Meeting times</title>
</head>

<body>
    <h1>Meeting times</h1>

    <h2>Saturday</h2>
    <p>Warm-up: <?= $saturdayWarmup ?> minutes</p>
    <p>Practice: <?= $saturdayPractice ?> minutes</p>
    <p>Total: <?= $saturdayTotal ?> minutes</p>
    <p>After the warm-up: <?= calculate_minutes_left($saturdayTotal, $saturdayWarmup) ?> minutes</p>

    <h2>Wednesday</h2>
    <p>Warm-up: <?= $wednesdayWarmup ?> minutes</p>
    <p>Practice: <?= $wednesdayPractice ?> minutes</p>
    <p>Total: <?= $wednesdayTotal ?> minutes</p>

    <h2>Open hour</h2>
    <p>Warm-up: <?= $openWarmup ?> minutes</p>
    <p>Practice: <?= $openPractice ?> minutes</p>
    <p>Total: <?= $openTotal ?> minutes</p>

    <p>
        <?= calculate_places_left(12, 7) ?>
    </p>
    <p>
        <?= calculate_places_left(12, 12) ?>
    </p>
    <p>
        <?= calculate_places_left(12, 15) ?>
    </p>

</body>

</html>