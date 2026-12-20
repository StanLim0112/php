# E07: Session-Based Counter

Between the meetings, members of the coding club check in each day that they practise. The
check-in page counts the check-ins of one member. The count must stay when the member reloads
the page or opens it again, and a reload must not add a check-in. In this exercise, you write the
PHP of that page, with a session.

## What you practise

- Starting a session, and reading a value from it with `isset()` first.
- Changing a value in the session from a POST request.
- Answering each change with a redirect (Post/Redirect/Get).
- Removing a value with `unset()`.

## Make your working folder

1. Copy the folder `d005-exercise-session-counter` to a place
   outside the lesson folder. This is your working folder for the exercise. It has three files:
   `README.md`, these instructions, `index.php`, the starter code, and `answers.md`, the questions that you answer.
2. Open `d005-exercise-session-counter` in VS Code, and open the terminal with `` Ctrl+` ``.
3. Run `php -S localhost:8000`, and open `http://localhost:8000` in your browser.

If another server still runs on port 8000, stop it first with `Ctrl+C` in its terminal. If you
want to start again, copy the folder again.

If you did the lesson in the same browser, its session has the key `practice_target`. That does
not disturb this exercise, because the counter uses its own key.

## The starter code

Open the page before you change anything. It shows "Check-ins: 0", and the buttons **Complete one
check-in** and **Clear**. The buttons send `action=increment` and `action=clear`, but the page
always shows 0, because the PHP has no session yet. The PHP block has only `$checkIns = 0;`, and
two comments that show where your code goes. Keep the HTML as it is.

## What the page must show

The page keeps the count in the session, under the key `check_ins`.

| Request | What happens | Check-ins |
| --- | --- | ---: |
| The first load | nothing changes | 0 |
| Complete one check-in | the count goes up by one, then a redirect | 1 |
| Reload with the reload button | nothing changes, and the browser asks nothing | 1 |
| Complete one check-in | the count goes up by one, then a redirect | 2 |
| An unknown action, for example `double` | nothing changes, no redirect | 2 |
| Clear | the key `check_ins` is removed, then a redirect | 0 |

Test each row in this order. For the unknown action, change the `value` of a button in the
developer tools, as in the lesson. Reload the page with the address bar afterwards, so that the
developer tools change is gone.

Watch the terminal: each change shows `[302]: POST /` and then `[200]: GET /index.php`.

## If you get stuck

Try each step yourself first. After you read a hint, change your code yourself and reload the
page.

<details>
<summary>The count goes to 1, and never higher</summary>

Write down the steps of the second check-in: which value does the code read from the session
before it adds one? Does the code read the session before the button is handled?

</details>

<details>
<summary>The count is 0 again after the redirect</summary>

Look at the first line of your PHP block. What must run before the code can use the session?

</details>

<details>
<summary>The browser asks to send the form again</summary>

Each change must end with `header('Location: index.php');` and `exit;`.

</details>

If the hints do not help, show your instructor three things: what you expected the page to show,
what it shows, and the line of code that you are looking at. Ask for a question that helps you
find the problem.

## Extra rules

Do this part after all the rows of the table are right, and after you answer question 1 in
`answers.md`.

Members sometimes select the button twice by mistake. Add an undo to the same page:

- A third button **Undo one check-in**, with `name="action"` and `value="undo"`.
- It takes one away from the count, then redirects.
- The count never goes below 0. **Undo** with the count 0 leaves it at 0.

Then test: two check-ins, three undos, and one check-in. This part gives no expected results:
check each count against the rules yourself.

## Write your answers

Your working folder already has `answers.md`, with these questions. Read them before you
start, so that you know what to look for. Write your answers in the file:

````markdown
# Session-Based Counter: my answers

## 1. Before the extra rules: for the second check-in, write the requests that the terminal shows, and the value of `$_SESSION['check_ins']` before and after each request.


## 2. After the extra rules: what does your code do for Undo when the count is 0? Write the lines that stop the count from going below 0.


## 3. A classmate wrote the increment like this. What does the page show after one check-in? Why?

```php
if ($action === 'increment') {
    $_SESSION['check_ins'] = $checkIns + 1;
    header('Location: index.php');
    exit;
}

$checkIns = 0;
if (isset($_SESSION['check_ins'])) {
    $checkIns = $_SESSION['check_ins'];
}
```


## 4. Another classmate wrote `$_SESSION['check_ins'] = 0;` for Clear, in place of `unset()`. Does the page show the same thing? What is different in the session?


## 5. The page counts check-ins per browser. A member checks in on their phone and on their laptop on the same day. What does each device show? Is that a problem for the club?
````

1. Open `answers.md` in your working folder.
2. Write your answer below each question. One to three sentences for each answer are enough.
3. Save the file.

## What you submit

- Your completed `index.php`, with the extra rules.
- Your `answers.md`.

Your instructor tells you how to submit your working folder.

You can ask an AI tool to explain an error message. Do not submit code from an AI tool that you
did not follow and test yourself, because you must be able to explain each line.
