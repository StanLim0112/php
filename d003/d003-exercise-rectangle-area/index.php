<?php

// TODO: Declare the function described in the exercise contract.
function calculate_rectangle_area($width, $height)
{
  return $width * $height;
}

$width = 6;
$height = 4;

// $width = 5;
// $height = 3;

// $width = 0;
// $height = 4;
// TODO: Call your function with these inputs and store its returned area.
$area = calculate_rectangle_area($width, $height);

// Extra rules
function calculate_rectangle_perimeter($width, $height)
{
  return ($width + $height) * 2;
}
$perimeter = calculate_rectangle_perimeter($width, $height);
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rectangle area practice</title>
</head>

<body>
  <main>
    <h1>Rectangle area practice</h1>
    <p>Width: <?= $width ?></p>
    <p>Height: <?= $height ?></p>
    <p>Area: <?= $area ?></p>
    <p>Perimeter: <?= $perimeter ?></p>
  </main>
</body>

</html>