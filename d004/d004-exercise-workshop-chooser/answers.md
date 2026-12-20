# Workshop Chooser: my answers

## 1. Before the extra rules: for each of the six rows of the table, write the value of the variable that holds the choice, and the block of your code that sets the message.

- The first load (GET): `$workshop` is not set (skipped); initial `$message = 'Choose a workshop and submit the form.';`
- Layout sent: `$workshop` is `'layout'`; `if ($workshop === 'layout')`
- Accessibility sent: `$workshop` is `'accessibility'`; `elseif ($workshop === 'accessibility')`
- "Choose a workshop" sent: `$workshop` is `''`; `else`
- No `workshop` key in the request: `$workshop` is `''` (via `isset()` fallback); `else`
- Any other value, for example `other`: `$workshop` is `'other'`; `else`

## 2. After the extra rules: how did you make the second paragraph appear only for Accessibility? Where in the page source is it for Layout?

- I initialized `$secondMessage = '';`, assigned `'Bring headphones for the screen reader practice.'` only inside the `elseif ($workshop === 'accessibility')` branch, and wrapped the second `<p>` in `<?php if ($secondMessage !== ''): ?>`.
- For Layout, the second paragraph is not in the page source at all—it is omitted completely.

## 3. A classmate wrote this code. Which rows of the table give the wrong message? Why?

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['workshop'])) {
        $message = 'Layout workshop selected.';
    } else {
        $message = 'Choose a listed workshop.';
    }
}
```

- Rows with the wrong message: Accessibility sent, "Choose a workshop" sent, and any other value (such as `other`).
- Why: The code only checks `isset($_POST['workshop'])` without comparing the value, so any present key—even `''`, `'accessibility'`, or `'other'`—sets `$message` to `'Layout workshop selected.'`.

## 4. Another classmate removed the `if` with `$_SERVER['REQUEST_METHOD']`, and kept the rest. What does the page show on the first load now? Why?

- On the first load, the page shows `Choose a listed workshop.` (with no undefined-key warning because `isset()` guards `$_POST['workshop']`).
- Why: Without the `POST` check, the body still executes on the initial `GET` request, sets `$workshop` to `''`, and enters the `else` branch.

## 5. In the menu, the label of an option is "Layout", and its value is `layout`. Which of the two does the browser send? Which one must your comparison use?

- The browser sends the option's `value` (`layout`), not the visible label (`Layout`).
- Your PHP comparison must use `'layout'` so it matches the string received in `$_POST['workshop']`.
