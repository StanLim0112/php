# E06: Workshop Chooser

After the Saturday meeting, the coding club runs two short workshops: Layout, about CSS layout,
and Accessibility, about pages that everyone can use. A member chooses one workshop in a form,
and the page confirms the choice. The page must also handle a request that does not name one of
the two workshops. In this exercise, you write the PHP that reads the form.

## What you practise

- Telling the first load (GET) from a sent form (POST).
- Checking a key with `isset()` before you read it from `$_POST`.
- Comparing the value with each allowed value.
- Answering with fixed messages only.

## Make your working folder

1. Copy the folder `d004-exercise-workshop-chooser` to a
   place outside the lesson folder. This is your working folder for the exercise. It has three
   files: `README.md`, these instructions, `index.php`, the starter code, and `answers.md`, the questions that you answer.
2. Open `d004-exercise-workshop-chooser` in VS Code, and open the terminal with `` Ctrl+` ``.
3. Run `php -S localhost:8000`, and open `http://localhost:8000` in your browser.

If another server still runs on port 8000, stop it first with `Ctrl+C` in its terminal. If you
want to start again, copy the folder again.

## The starter code

Open the page before you change anything. It shows the menu, the **Choose** button, and "Choose a
workshop and submit the form.". The form works, but the page shows the same message after each
request, because the PHP does not read the form yet. Your code goes in place of the two `//
TODO` comments. Keep the form and the HTML as they are.

## What the page must show

| Request | Message |
| --- | --- |
| The first load (GET) | Choose a workshop and submit the form. |
| Layout sent | Layout workshop selected. |
| Accessibility sent | Accessibility workshop selected. |
| "Choose a workshop" sent | Choose a listed workshop. |
| No `workshop` key in the request | Choose a listed workshop. |
| Any other value, for example `other` | Choose a listed workshop. |

The page never writes the sent value into the page. It shows only the messages in this table.

Test each row. For the last two rows, change the form in the developer tools, as in the lesson:
change the `name` of the `<select>` for a missing key, and change the `value` of an option for
another value. Reload the page with the address bar after each test, so that the developer tools
changes are gone.

## If you get stuck

Try each step yourself first. After you read a hint, change your code yourself and reload the
page.

<details>
<summary>A warning about an undefined array key</summary>

The code reads `$_POST['workshop']` in a request that does not have that key. Which check must
come before the read?

</details>

<details>
<summary>The value `other` shows a success message</summary>

Look at the condition of each success message. Does each one compare the value with exactly one
workshop? Which block runs for a value that matches no workshop?

</details>

If the hints do not help, show your instructor three things: what you expected the page to show,
what it shows, and the line of code that you are looking at. Ask for a question that helps you
find the problem.

## Extra rules

Do this part after all six rows give the right message, and after you answer question 1 in
`answers.md`.

The club adds a third workshop, and a note for one of the workshops:

- A third option in the menu: "Testing", with the value `testing`. When it is sent, the page shows
  "Testing workshop selected.".
- When Accessibility is sent, the page shows a second paragraph below the message: "Bring
  headphones for the screen reader practice.". For all other requests, the page has no second
  paragraph.

Then test all the rows of the table again, and Testing. This part gives no expected results for
the second paragraph: check it against the rules yourself, also in the page source.

## Write your answers

Your working folder already has `answers.md`, with these questions. Read them before you
start, so that you know what to look for. Write your answers in the file:

````markdown
# Workshop Chooser: my answers

## 1. Before the extra rules: for each of the six rows of the table, write the value of the variable that holds the choice, and the block of your code that sets the message.


## 2. After the extra rules: how did you make the second paragraph appear only for Accessibility? Where in the page source is it for Layout?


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


## 4. Another classmate removed the `if` with `$_SERVER['REQUEST_METHOD']`, and kept the rest. What does the page show on the first load now? Why?


## 5. In the menu, the label of an option is "Layout", and its value is `layout`. Which of the two does the browser send? Which one must your comparison use?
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
