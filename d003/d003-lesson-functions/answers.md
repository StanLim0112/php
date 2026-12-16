# Functions: my answers

One to three sentences for each answer is enough.

## 1. What does this page show? Write the values of `$minutes` and `$breaks` during the call, and the line on the page.

```php
<?php

function calculate_break_minutes($minutes, $breaks)
{
    return $minutes * $breaks;
}

$total = calculate_break_minutes(10, 3);
?>
<p>Breaks: <?= $total ?> minutes</p>
```

- Values during the call: `$minutes` is `10` and `$breaks` is `3`.
- Line shown on the page: `<p>Breaks: 30 minutes</p>`.

## 2. A classmate wrote this function. The page shows `Total: 30 minutes` in place of `Total: 60 minutes`. Why? What do you change?

```php
<?php

function calculate_total_minutes($warmupMinutes, $practiceMinutes)
{
    return $warmupMinutes + $warmupMinutes;
}

$saturdayTotal = calculate_total_minutes(15, 45);
?>
<p>Total: <?= $saturdayTotal ?> minutes</p>
```

- Why and what to change: The function adds `$warmupMinutes + $warmupMinutes` (`15 + 15 = 30`) instead of using `$practiceMinutes`; change `return $warmupMinutes + $warmupMinutes;` to `return $warmupMinutes + $practiceMinutes;`.

## 3. A classmate wants to calculate the average length of two sessions. The function returns `67.5` for the sessions 40 and 55. Is that right? What does the function calculate? What do you change?

```php
function calculate_average_minutes($first, $second)
{
    return $first + $second / 2;
}
```

- Is it right: No, `67.5` is wrong (the average of `40` and `55` is `47.5`).
- What the function calculates: Because `/` runs before `+`, it calculates `40 + (55 / 2)` (`40 + 27.5 = 67.5`).
- What to change: Change the return line to `return ($first + $second) / 2;`.

## 4. This page shows a warning in place of the total, but the function calculates the right value. Why? Find two ways to fix it.

```php
<?php

function calculate_total_minutes($warmupMinutes, $practiceMinutes)
{
    return $warmupMinutes + $practiceMinutes;
}

calculate_total_minutes(15, 45);
?>
<p>Total: <?= $total ?> minutes</p>
```

- Why it shows a warning: The function calculates `60` and returns it, but its return value is not saved into `$total`, so `<?= $total ?>` references an undefined variable.
- Fix 1: Assign the call to `$total` (`$total = calculate_total_minutes(15, 45);`) before echoing `$total`.
- Fix 2: Call the function directly inside the echo tag (`<p>Total: <?= calculate_total_minutes(15, 45) ?> minutes</p>`) instead of using `$total`.

## 5. The open hour has 0 minutes of warm-up. Why does `calculate_total_minutes(0, 50)` give a total that makes sense, but `calculate_minutes_left(0, 50)` does not? What do the two numbers mean in each call?
- Why `calculate_total_minutes(0, 50)` makes sense and what the numbers mean: `0` is warm-up minutes and `50` is practice minutes, so `0 + 50 = 50` gives the total session length.
- Why `calculate_minutes_left(0, 50)` does not make sense and what the numbers mean: It calculates `$totalMinutes - $usedMinutes` (`0 - 50 = -50`), treating `0` as total minutes and `50` as used minutes, which gives negative remaining time and swaps the intended order of arguments.
