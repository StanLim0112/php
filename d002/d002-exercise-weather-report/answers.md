# Weather Report: my answers

## 1. Before the extra rule: which word does the page show for 32, 30, 24, 20, 19 and 12? Which lines of your code decide the word for 30?

- Words shown: 32 shows Hot, 30 shows Hot, 24 shows Warm, 20 shows Warm, 19 shows Cool, and 12 shows Cool.
- Lines that decide 30: `<?php if ($temperature >= 30): ?>` and `<p>Hot</p>`, because `30 >= 30` is true and matches the first temperature condition.

## 2. After the extra rule: which word does the page show for 5, 0, -1 and -12? Where in the chain did you put the check for "Freezing", and why there?

- Words shown: 5 shows Cool, 0 shows Cool, -1 shows Freezing, and -12 shows Freezing.
- Where and why: Put Freezing in the final else block after elseif ($temperature >= 0) for Cool so 0 stays Cool and temperatures below 0 fall through to Freezing.

## 3. A classmate wrote the checks in this order. Which temperatures get the wrong word? What do you change?

```php
<?php if ($temperature >= 20): ?>
  <p>Warm</p>
<?php elseif ($temperature >= 30): ?>
  <p>Hot</p>
<?php else: ?>
  <p>Cool</p>
<?php endif; ?>
```

- Temperatures with the wrong word: Temperatures of 30 or more (such as 32 and 30) show Warm instead of Hot because $temperature >= 20 is true first and skips elseif ($temperature >= 30).
- What to change: Put the $temperature >= 30 (Hot) check before $temperature >= 20 (Warm), then check $temperature >= 0 (Cool) with Freezing in the final else block.

## 4. The club changes the rule: "Hot" is now 35 degrees or more. Which line do you change? Which of the temperatures 32, 30, 24, 20, 19 and 12 now show a different word?

- Line to change: Change `<?php if ($temperature >= 30): ?>` to `<?php if ($temperature >= 35): ?>`.
- Temperatures with a different word: 32 and 30 now show Warm instead of Hot, while 24, 20, 19, and 12 stay unchanged.

## 5. The temperature can be a number with a decimal, for example `29.5`. Which word does your page show for `29.5`? Is it right?

- Word shown and whether it is right: For 29.5, the page shows Warm, which is right because 29.5 is below 30 (not Hot) and 20 or more (Warm).

