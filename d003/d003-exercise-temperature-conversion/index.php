<?php

function celsius_to_fahrenheit($celsius)
{
  return ($celsius * 9 / 5) + 32;
}

$celsius = 0;
// $celsius = 100;
// $celsius = 20;
// $celsius = -40;
$fahrenheit = celsius_to_fahrenheit($celsius);

// Extra Rule
function fahrenheit_to_celsius($fahrenheit)
{
  return ($fahrenheit - 32) * 5 / 9;
}

$fahrenheitInput = 212;
// $fahrenheitInput = 32;
// $fahrenheitInput = 98.6;
$celsiusResult = fahrenheit_to_celsius($fahrenheitInput);
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Temperature conversion</title>
</head>

<body>
  <main>
    <h1>Temperature conversion</h1>
    <p><?= $celsius ?> C equals <?= $fahrenheit ?> F.</p>
    <p><?= $fahrenheitInput ?> F equals <?= $celsiusResult ?> C.</p>
  </main>
</body>

</html>