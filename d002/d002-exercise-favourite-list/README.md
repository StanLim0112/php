# E02: Favourite List

A club member keeps a list of their favourite web topics on their profile page. Some members have
three favourites, and new members have none yet. The page must show the list, or a message when
the list is empty, and never an empty list. In this exercise, you write that page.

## What you practise

- Repeating one `<li>` for each value of an array with `foreach`.
- Choosing a message or a whole list with `if` and `else`.
- Testing the empty array.

## Make your working folder

1. Copy the folder `d002-exercise-favourite-list` to a place
   outside the lesson folder. This is your working folder for the exercise. It has three files:
   `README.md`, these instructions, `index.php`, the starter code, and `answers.md`, the questions that you answer.
2. Open `d002-exercise-favourite-list` in VS Code, and open the terminal with `` Ctrl+` ``.
3. Run `php -S localhost:8000`, and open `http://localhost:8000` in your browser.

If another server still runs on port 8000, stop it first with `Ctrl+C` in its terminal. If you
want to start again, copy the folder again.

## The starter code

Open the page before you change anything. It shows the message "No favourites yet." and one list
item, `TODO: current favourite`, because no PHP chooses or repeats them yet.

Keep the array, the heading and the text of the message. You decide where the condition and the
loop go.

## What the page must show

- For the array in the starter (three values), the page shows a list with three items, in the
  order of the array, and no message.
- For an empty array, `$favourites = [];`, the page shows only "No favourites yet." The page
  source has no `<ul>`.
- The list has one `<li>` in the code. PHP repeats it for each value.
- Use only `if`, `else` and `foreach`, as in the lesson.

Test both arrays. Then add a fourth value to the array, for example `'PHP functions'`, and check
that the list has four items without any other change. Put the array back to its three values.

## If you get stuck

Try each step yourself first. After you read a hint, change your code yourself and reload the
page.

<details>
<summary>The empty array still gives an empty list in the page source</summary>

Which lines does PHP send in every case? Look at where your `<?php endif; ?>` is. The whole
list, from `<ul>` to `</ul>`, belongs to one case only.

</details>

<details>
<summary>Every item shows the same text, or `Array`</summary>

Look at the short echo inside the loop. Does it read the array, or the value of one iteration?

</details>

If the hints do not help, show your instructor three things: what you expected the page to show,
what it shows, and the line of code that you are looking at. Ask for a question that helps you
find the problem.

## Extra rules

Do this part after both arrays give the right page, and after you answer question 1 in
`answers.md`.

Members can hide their list. Add these rules to the same page:

- Add the variable `$isPublic` with the value `true`, below the array.
- When `$isPublic` is `false`, the page shows only the heading and "This list is private." It
  shows no list and not "No favourites yet.", whatever the array is.
- When `$isPublic` is `true`, the page works as before.

## Write your answers

Your working folder already has `answers.md`, with these questions. Read them before you
start, so that you know what to look for. Write your answers in the file:

````markdown
# Favourite List: my answers

## 1. Before the extra rules: which lines does the page source show between `<h1>` and `</main>` for the three favourites? Which lines for `$favourites = [];`?


## 2. After the extra rules: which lines does the page source show between `<h1>` and `</main>` for `$isPublic = false;` and the three favourites?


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


## 4. The array has four favourites. How many times does your loop run? How many times does your `if ($favourites === [])` check run? Why are the two numbers different?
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
