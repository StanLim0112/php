# PHP inside HTML: my answers

One to three sentences for each answer is enough.

## 1. What HTML does the browser receive for this file? Write the lines that View Page Source shows for the body.

```php
<?php

$room = 'Studio 2';
$seats = 12;
?>
<body>
  <h1>Room: <?= $room ?></h1>
  <p><?= $seats ?> seats in <?= $room ?></p>
</body>
```
- Lines shown in View Page Source for the body:
  <body>
    <h1>Room: Studio 2</h1>
    <p>12 seats in Studio 2</p>
  </body>

## 2. A classmate's page shows a warning in place of the room. What is wrong? Which line do you change, and how?

```php
<?php

$room = 'Studio 2';
?>
<p>Room: <?= $Room ?></p>
```
- What is wrong: PHP variable names are case-sensitive, so `$Room` does not match `$room` and is undefined, causing PHP to show an undefined variable warning[span_3](start_span)[span_3](end_span).
- Which line to change and how: Change `<p>Room: <?= $Room ?></p>` to `<p>Room: <?= $room ?></p>` so it uses the lowercase `$room`


## 3. A classmate wrote this file. The page shows `Length: 45 minutes minutes`. Why? Change one line so that the page shows `Length: 45 minutes`, and keep the HTML line as it is.

```php
<?php

$durationMinutes = '45 minutes';
?>
<p>Length: <?= $durationMinutes ?> minutes</p>

```
- Why the page shows `Length: 45 minutes minutes`: `$durationMinutes` already includes the word `minutes` in `'45 minutes'`, and the HTML paragraph already has ` minutes` after the short echo, duplicating the word[span_3](start_span)[span_3](end_span).
- Which line to change and how: Change `$durationMinutes = '45 minutes';` to `$durationMinutes = 45;` while keeping `<p>Length: <?= $durationMinutes ?> minutes</p>`


## 4. A classmate double-clicks `index.php` in the file manager. The browser shows the whole file as plain text, from `<?php` to `</html>`, with no heading. Why? What must they do to see the page?
- Why the browser shows the whole file as plain text: Double-clicking `index.php` opens it directly via the file manager without a web server, so the PHP code is never executed and the file is shown as plain text
- What they must do: Start the server in their working folder using `php -S localhost:8000` and open `http://localhost:8000` in the browser

## 5. This file has a mistake on line 3. Which line does the parse error name? Why does PHP not name line 3?

```php
<?php

$topic = 'Functions'
$durationMinutes = 30;
?>
<p><?= $topic ?></p>
```

- Line named by the parse error: Line 4 (`$durationMinutes = 30;`)
- Why PHP does not name line 3: Line 3 is missing a semicolon (`;`) at the end of the statement, so PHP keeps reading onto line 4 and reports the unexpected variable `$durationMinutes` there instead

