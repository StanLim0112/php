# E03: Weather Report

On Saturdays, the coding club sometimes meets outside, in the college garden. Its weather page
shows the temperature and one word for it: Hot, Warm or Cool. Sometimes the weather service
sends no data, and then the page must say so and show no temperature. In this exercise, you write
the conditions of that page.

## What you practise

- Choosing one of several blocks with `if`, `elseif` and `else`.
- Comparing numbers with `>=` and `<`.
- Putting the checks in the right order.
- A choice inside another choice.

## Make your working folder

1. Copy the folder `d002-exercise-weather-report` to a place
   outside the lesson folder. This is your working folder for the exercise. It has three files:
   `README.md`, these instructions, `index.php`, the starter code, and `answers.md`, the questions that you answer.
2. Open `d002-exercise-weather-report` in VS Code, and open the terminal with `` Ctrl+` ``.
3. Run `php -S localhost:8000`, and open `http://localhost:8000` in your browser.

If another server still runs on port 8000, stop it first with `Ctrl+C` in its terminal. If you
want to start again, copy the folder again.

## The starter code

Open the page before you change anything. It shows "Temperature: 24 degrees" and "Cool". It
shows "Cool" for every temperature, because each condition is `false` for now:

~~~php
<?php if (false /* TODO: hot comparison */): ?>
~~~

`/* ... */` is a comment: PHP does not run it. Replace each `false /* TODO: ... */` with a
condition. Keep the messages and the HTML as they are.

## What the page must show

- When `$weatherAvailable` is `false`, the page shows only "Weather data is unavailable.", and no
  temperature and no word.
- When `$weatherAvailable` is `true`, the page shows the temperature and one word:
  - "Hot" for 30 degrees or more.
  - "Warm" for 20 degrees or more, and less than 30.
  - "Cool" for less than 20 degrees.

Test these cases: `$weatherAvailable` set to `false`, and the temperatures `32`, `30`, `24`,
`20`, `19` and `12`. Put the starter values back at the end: `true` and `24`.

## If you get stuck

Try each step yourself first. After you read a hint, change your code yourself and reload the
page.

<details>
<summary>32 shows "Warm"</summary>

PHP sends the block of the first condition that is `true`. 32 is 20 or more, and also 30 or more.
Which check must come first?

</details>

<details>
<summary>30 or 20 shows the wrong word</summary>

These are the boundaries. Is 30 "30 or more"? Check that you used `>=`, not `>`.

</details>

If the hints do not help, show your instructor three things: what you expected the page to show,
what it shows, and the line of code that you are looking at. Ask for a question that helps you
find the problem.

## Extra rules

Do this part after all the cases give the right word, and after you answer question 1 in
`answers.md`.

On cold mornings, the club wants a warning. Add this rule to the same page:

- For a temperature below 0 degrees, the page shows "Freezing" in place of "Cool".
- 0 degrees is still "Cool".

Then test these temperatures: `5`, `0`, `-1` and `-12`. This part gives no expected results:
check each word against the rules yourself.

## Write your answers

Your working folder already has `answers.md`, with these questions. Read them before you
start, so that you know what to look for. Write your answers in the file:

````markdown
# Weather Report: my answers

## 1. Before the extra rule: which word does the page show for 32, 30, 24, 20, 19 and 12? Which lines of your code decide the word for 30?


## 2. After the extra rule: which word does the page show for 5, 0, -1 and -12? Where in the chain did you put the check for "Freezing", and why there?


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


## 4. The club changes the rule: "Hot" is now 35 degrees or more. Which line do you change? Which of the temperatures 32, 30, 24, 20, 19 and 12 now show a different word?


## 5. The temperature can be a number with a decimal, for example `29.5`. Which word does your page show for `29.5`? Is it right?
````

1. Open `answers.md` in your working folder.
2. Write your answer below each question. One to three sentences for each answer are enough.
3. Save the file.

## What you submit

- Your completed `index.php`, with the extra rule.
- Your `answers.md`.

Your instructor tells you how to submit your working folder.

You can ask an AI tool to explain an error message. Do not submit code from an AI tool that you
did not follow and test yourself, because you must be able to explain each line.
