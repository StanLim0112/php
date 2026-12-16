# Favourite List: my answers

## 1. Before the extra rules: which lines does the page source show between `<h1>` and `</main>` for the three favourites? Which lines for `$favourites = [];`?

- Three favourites:
<ul>
  <li>Accessible HTML</li>
  <li>Responsive CSS</li>
  <li>Small JavaScript interactions</li>
</ul>

- Empty array ($favourites = [];):
<p>No favourites yet.</p>

## 2. After the extra rules: which lines does the page source show between `<h1>` and `</main>` for `$isPublic = false;` and the three favourites?

  <p>This list is private.</p>

## 3. A classmate checks for an empty list like this. What does the page show for `$favourites = [];`? Why? What do you change?

```php
<?php if ($favourites === ''): ?>
  <p>No favourites yet.</p>
<?php else: ?>
  <ul>
    <?php foreach ($favourites as $favourite): ?>
      <li><?= $favourite ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
```

- What the page shows: An empty `<ul></ul>` list (and no `No favourites yet.` message).
- Why: `$favourites === ''` checks if `$favourites` is an empty string (`''`), which is `false` for an empty array (`[]`), so PHP enters the `else` branch and loops over zero items.
- What to change: Change `$favourites === ''` to `$favourites === []` to check for an empty array.

## 4. The array has four favourites. How many times does your loop run? How many times does your `if ($favourites === [])` check run? Why are the two numbers different?

- Loop runs: 4 times (once for each item in the four-item array).
- `if ($favourites === [])` check runs: 1 time per page load.
- Why they differ: The `if` check evaluates once to pick a branch, whereas `foreach` repeats once for each element in `$favourites`.
