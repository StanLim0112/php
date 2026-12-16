# PHP Event Card: my answers

## 1. Before the extra rules: which lines does the page source show between `<body>` and `</body>`?
```html
<body>
  <main>
    <article>
      <h1>Community code hour</h1>
      <p>Topic: Building pages with PHP</p>
      <p>Length: 30 minutes</p>
    </article>
  </main>
</body>
```

## 2. After the extra rules: which lines does the page source show between `<body>` and `</body>`?

```html
<body>
  <main>
    <article>
      <h1>Community code hour in Lab 3</h1>
      <p>Topic: Building pages with PHP</p>
      <p>Room: Lab 3</p>
      <p>Length: 30 minutes, with a 10 minute break.</p>
    </article>
  </main>
</body>
```

## 3. A classmate typed the heading by hand. The club changes `$eventTitle` to `'Evening code hour'`. What do the tab and the heading show now? Which line must the classmate change, and how?

```php
<title><?= $eventTitle ?></title>
...
<h1>Community code hour</h1>
```

- What the tab and heading show now: The browser tab shows `Evening code hour`, while the heading still shows `Community code hour` because it was typed by hand instead of using `$eventTitle`.
- Which line to change and how: Change `<h1>Community code hour</h1>` to `<h1><?= $eventTitle ?></h1>` so it outputs `$eventTitle`.

## 4. A classmate's room line has a mistake. What does the page show? Which part of the line is wrong?

```php
<p>Room: <?= $room ></p>
```

- What the page shows: PHP reports a syntax/parse error instead of showing the room line because the short echo tag is not properly closed
- Which part of the line is wrong: The closing part `>` at the end of `<?= $room >` is missing its `?`—it should be `?>` (`<?= $room ?>`)

## 5. The club wants the tab to show `Community code hour - Saturday coding club`, and the heading must not change. Which line do you change, and what does it look like? Why does the heading not change?

- Which line to change and what it looks like: Change `<title><?= $eventTitle ?></title>` to `<title><?= $eventTitle ?> - Saturday coding club</title>`.
- Why the heading does not change: The `<title>` tag only controls the browser tab text, while the `<h1>` heading is a separate element in the body that renders its own output independently.
