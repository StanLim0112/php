# E01: PHP Event Card

The Saturday coding club runs a second event, the Community code hour. It needs its own event
page, with the same idea as the page from the lesson: each value is written once, in a
variable, and PHP puts it into every place that needs it. In this exercise, you write that page.

## What you practise

- Giving variables string values and number values.
- Writing values into the HTML with short echoes.
- Using one variable in two places.
- Keeping the words around a value as plain HTML.

## Make your working folder

1. Copy the folder `d001-exercise-event-card` to a place outside the
   lesson folder. This is your working folder for the exercise. It has three files: `README.md`, these instructions, `index.php`,
   the starter code, and `answers.md`, the questions that you answer.
2. Open `d001-exercise-event-card` in VS Code, and open the terminal with `` Ctrl+` ``.
3. Run `php -S localhost:8000`, as in the section "Run your first PHP page" of the lesson.
4. Open `http://localhost:8000` in your browser.

If a server from the lesson still runs, stop it first with `Ctrl+C` in its terminal, because
only one server can use port 8000. If you want to start again, copy the folder again.

## The starter code

Open the page before you change anything. It shows `TODO: event title` in the tab and in the
heading, because the HTML has placeholder text and no PHP yet. The `TODO` comments in the PHP
block say which variables to write.

Keep the HTML as it is. Replace each placeholder with a short echo.

## What the page must show

| Place on the page | What it shows |
| --- | --- |
| Browser tab | Community code hour |
| Heading | Community code hour |
| Topic | Topic: Building pages with PHP |
| Length | Length: 30 minutes |

- The PHP block has three variables: `$eventTitle` with the string `'Community code hour'`,
  `$topic` with the string `'Building pages with PHP'`, and `$durationMinutes` with the number
  `30`.
- The tab and the heading both read `$eventTitle`.
- The words "Topic: ", "Length: " and " minutes" stay plain HTML, outside the short echoes.

When the page matches the table, check the page source (right-click, **View Page Source**). It
must show the values, and no `<?=` and no `$`.

## If you get stuck

Try each step yourself first. After you read a hint, change your code yourself and reload the
page.

<details>
<summary>The tab and the heading show different text</summary>

Do both places read the same variable? Compare the two short echoes with the name in the PHP
block, letter by letter.

</details>

<details>
<summary>The page shows a warning or a parse error</summary>

Read the line number in the message, and look at that line and the line above it. Check that each
assignment ends with `;`, that each string has a quote at both ends, and that each `<?=` has its
`?>`.

</details>

If the hints do not help, show your instructor three things: what you expected the page to show,
what it shows, and the line of code that you are looking at. Ask for a question that helps you
find the problem.

## Extra rules

Do this part after the page matches the table, and after you answer question 1 in `answers.md`.

The club adds a room and a break to the event. Add these rules to the same page:

- Add the variable `$room` with the value `'Lab 3'`.
- The heading shows the event title and the room: `Community code hour in Lab 3`. The tab still
  shows only `Community code hour`.
- Add a paragraph below the topic that shows `Room: Lab 3`.
- Add the variable `$breakMinutes` with the number `10`.
- The length paragraph shows `Length: 30 minutes, with a 10 minute break`.

The room is written only once in `index.php`, in the PHP block. The same is true for every other
value.

## Write your answers

Your working folder already has `answers.md`, with these questions. Read them before you
start, so that you know what to look for. Write your answers in the file:

````markdown
# PHP Event Card: my answers

## 1. Before the extra rules: which lines does the page source show between `<body>` and `</body>`?


## 2. After the extra rules: which lines does the page source show between `<body>` and `</body>`?


## 3. A classmate typed the heading by hand. The club changes `$eventTitle` to `'Evening code hour'`. What do the tab and the heading show now? Which line must the classmate change, and how?

```php
<title><?= $eventTitle ?></title>
...
<h1>Community code hour</h1>
```


## 4. A classmate's room line has a mistake. What does the page show? Which part of the line is wrong?

```php
<p>Room: <?= $room ></p>
```


## 5. The club wants the tab to show `Community code hour - Saturday coding club`, and the heading must not change. Which line do you change, and what does it look like? Why does the heading not change?
````

1. Open `answers.md` in your working folder.
2. Write your answer below each question. For questions 1 and 2, copy the lines from the page
   source. For the other questions, one to three sentences are enough.
3. Save the file.

## What you submit

- Your completed `index.php`, with the extra rules.
- Your `answers.md`.

Your instructor tells you how to submit your working folder.

You can ask an AI tool to explain an error message. Do not submit code from an AI tool that you
did not follow and test yourself, because you must be able to explain each line.
