# Forms and requests: my answers

One to three sentences for each answer is enough.

## 1. A member opens this page, chooses Large, and selects Order. Which method has the request? Which pair does the browser send? What does the page show?

```php
<?php

$message = 'Choose a size.';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['size'])) {
        $size = $_POST['size'];
    } else {
        $size = '';
    }

    if ($size === 'large') {
        $message = 'You ordered a large T-shirt.';
    } else {
        $message = 'You ordered a small T-shirt.';
    }
}
?>
<form method="post">
  <label for="shirt-size">Size</label>
  <select id="shirt-size" name="size">
    <option value="small">Small</option>
    <option value="large">Large</option>
  </select>
  <button type="submit">Order</button>
</form>
<p><?= $message ?></p>
```

The request uses `POST`, the browser sends `size=large`, and the page shows `You ordered a large T-shirt.`.

## 2. In the page of question 1, a classmate changes the PHP to read `$_POST['shirt-size']`. Every order now says "You ordered a small T-shirt." Why? What do you change?

- What happens: Every order shows `You ordered a small T-shirt.`.
- Why: The browser sends `size` (from `name="size"`), not `shirt-size` (which is only the `id` for the label), so `isset($_POST['shirt-size'])` is false, `$size` becomes `''`, and the `else` branch runs.
- What to change: Read `$_POST['size']` instead of `$_POST['shirt-size']` (or change the `<select>` `name` attribute to match).

## 3. The page of question 1 has a problem: a value that is not `large` gives "You ordered a small T-shirt.", also for a missing key or a changed value. Change the PHP, so that only `small` gives that message, and any other value gives "Choose a size from the list.".

```php
    if ($size === 'large') {
        $message = 'You ordered a large T-shirt.';
    } elseif ($size === 'small') {
        $message = 'You ordered a small T-shirt.';
    } else {
        $message = 'Choose a size from the list.';
    }
```

## 4. A classmate checks the number of tickets with this code. The member chooses `2`, but the page always shows "Choose 1 or 2 tickets.". Why?

```php
if ($_POST['tickets'] === 2) {
    $message = 'You ordered 2 tickets.';
} else {
    $message = 'Choose 1 or 2 tickets.';
}
```

- What happens: The page always shows `Choose 1 or 2 tickets.`, even when `2` is chosen.
- Why: Values in `$_POST` arrive as strings (`'2'`), and strict comparison (`===`) with the integer `2` is always `false`.
- What to change: Compare against the string `'2'` (`$_POST['tickets'] === '2'`), and check `isset($_POST['tickets'])` first so a missing key does not trigger a warning.

## 5. Your page shows only messages that you wrote. Why is that safer than `<p>You joined: <?= $group ?></p>`? What can a member put into the value?

- What happens: Fixed messages keep the output predictable regardless of what arrives in `$_POST`, whereas echoing `<?= $group ?>` renders raw user-controlled text into the HTML.
- Why: The browser controls form submissions and can edit option values in DevTools or send custom POST requests, so unescaped values can break the page layout or inject HTML/scripts.
- What a member can put in the value: Any text or markup, such as `<b>project</b>` or `<script>...</script>`.
