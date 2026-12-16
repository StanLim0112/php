# Conditions and loops: my answers

One to three sentences for each answer is enough.

## 1. What does this code show for `$placesLeft = 3`? What does it show for `$placesLeft = 0`? Is that right? What do you change?

```php
<?php if ($placesLeft <= 3): ?>
  <p>Only a few places left.</p>
<?php elseif ($placesLeft === 0): ?>
  <p>This meeting is full.</p>
<?php else: ?>
  <p><?= $placesLeft ?> places left.</p>
<?php endif; ?>
```

- For `$placesLeft = 3`: Shows `Only a few places left.` because `3 <= 3` is true.
- For `$placesLeft = 0`: Also shows `Only a few places left.` because PHP checks conditions top-to-bottom and `0 <= 3` matches first, skipping `elseif ($placesLeft === 0)`.
- Is that right? & What to change: No—when `$placesLeft` is `0`, it should say `This meeting is full.`. Swap the conditions so `if ($placesLeft === 0)` is checked first and `elseif ($placesLeft <= 3)` is checked second.

## 2. The club changes the rule: "a few places" is now 1 to 5 places, not 1 to 3. Which line of the lesson's page do you change, and how? Which values of `$placesLeft` now show a different message?

- Line to change: Change `<?php elseif ($placesLeft <= 3): ?>` to `<?php elseif ($placesLeft <= 5): ?>`.
- Values with a different message: With `$placesLeft === 0` checked first, `$placesLeft` values of `4` and `5` now show `Only a few places left.` instead of `<number> places left.`.

## 3. A classmate put the heading inside the loop. Which lines does the page source show between `<ul>` and `</ul>`? Where must the heading go?

```php
<?php
$sessions = ['Quiz', 'Talk', 'Pair programming'];
?>
<ul>
  <?php foreach ($sessions as $session): ?>
    <h2>Programme</h2>
    <li><?= $session ?></li>
  <?php endforeach; ?>
</ul>
```

- Lines between `<ul>` and `</ul>`: Repeats `<h2>Programme</h2>` before each `<li>` (`Quiz`, `Talk`, and `Pair programming`) because the heading is inside the `foreach` loop.
- Where the heading must go: Move `<h2>Programme</h2>` outside the loop and above `<ul>` so it appears only once.

## 4. A classmate's page shows "The programme is not ready yet." and an empty list for `$sessions = [];`. What is wrong? What do you change?

```php
<?php if ($sessions === []): ?>
  <p>The programme is not ready yet.</p>
<?php endif; ?>
<ul>
  <?php foreach ($sessions as $session): ?>
    <li><?= $session ?></li>
  <?php endforeach; ?>
</ul>
```

- What is wrong: The `<ul>` is outside the conditional block with no `else`, so PHP still outputs an empty `<ul></ul>` when `$sessions` is empty.
- What to change: Add `<?php else: ?>` after the paragraph and move `<?php endif; ?>` after `</ul>` so the list only appears when there are sessions.

## 5. Why does `$sessions === []` give `false` for `$sessions = ['Quiz'];`, but `$placesLeft === 0` gives `true` for `$placesLeft = 0`? What does each comparison check?

- Why `$sessions === []` gives `false`: `$sessions` has one item (`'Quiz'`), so it is not an empty array (`[]`).
- Why `$placesLeft === 0` gives `true`: `$placesLeft` has the integer value `0`, which matches `0` in both value and type.
- What each comparison checks: `===` checks if both sides are equal in both value and type—`$sessions === []` checks if `$sessions` is an empty array, and `$placesLeft === 0` checks if `$placesLeft` is strictly equal to integer `0`.
