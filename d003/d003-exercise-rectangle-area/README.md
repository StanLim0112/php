# E04: Rectangle Area

The coding club wants new tables for its room. The furniture shop sells table tops by area: the
width multiplied by the height. The club page shows the size of each table top and its area, so
that the club can compare the prices. In this exercise, you write the function that calculates
the area, and the page shows its result.

## What you practise

- Declaring a function with two parameters.
- Calling the function, and keeping the returned value in a variable.
- Writing the returned value into the page outside the function.
- Testing the value 0.

## Make your working folder

1. Copy the folder `d003-exercise-rectangle-area` to a place
   outside the lesson folder. This is your working folder for the exercise. It has three files:
   `README.md`, these instructions, `index.php`, the starter code, and `answers.md`, the questions that you answer.
2. Open `d003-exercise-rectangle-area` in VS Code, and open the terminal with `` Ctrl+` ``.
3. Run `php -S localhost:8000`, and open `http://localhost:8000` in your browser.

If another server still runs on port 8000, stop it first with `Ctrl+C` in its terminal. If you
want to start again, copy the folder again.

## The starter code

Open the page before you change anything. It shows "Width: 6", "Height: 4" and "Area: TODO". The
file has no function and no call yet. The lines that start with `//` are comments: PHP does not
run them. They show where your code goes. You can delete them when your code is in place.

## The contract

The **contract** of a function says what the function gets and what it returns. Write the
function to this contract:

~~~text
Name: calculate_rectangle_area
Parameters: $width, $height
Return: the width multiplied by the height
~~~

## What the page must show

1. Declare the function `calculate_rectangle_area` in the PHP block.
2. Call it with `$width` and `$height`, and keep the result in the variable `$area`.
3. Replace `TODO` in the `Area` line with the value of `$area`.

With the starter values, the page shows "Area: 24".

Then test these cases. For each case, change `$width` and `$height` in the PHP block, so that the
page shows the size that you test:

| Width | Height | Area |
| ---: | ---: | ---: |
| 6 | 4 | 24 |
| 5 | 3 | 15 |
| 0 | 4 | 0 |

Put the starter values back at the end: `6` and `4`.

## If you get stuck

Try each step yourself first. After you read a hint, change your code yourself and reload the
page.

<details>
<summary>The page shows a fatal error about an undefined function</summary>

Compare the name in the call with the name in the declaration, letter by letter. The contract
gives the name.

</details>

<details>
<summary>The page shows "Area: " with no number</summary>

Find the place where the area goes into the page. Does it write `$area`? Then check the function:
does its body start with `return`?

</details>

If the hints do not help, show your instructor three things: what you expected the page to show,
what it shows, and the line of code that you are looking at. Ask for a question that helps you
find the problem.

## Extra rules

Do this part after the three cases give the right area, and after you answer question 1 in
`answers.md`.

The shop also sells a rubber edge for the table tops. The edge goes all the way around, so its
length is the **perimeter**: add the width and the height, then multiply the sum by 2. Add
this to the same page:

- A second function, `calculate_rectangle_perimeter`, with the parameters `$width` and `$height`.
  It returns the perimeter.
- A new line below the area: "Perimeter: N", with the value that the function returns.

Then test the sizes `6` by `4`, `5` by `3` and `0` by `4`. This part gives no expected results:
calculate each perimeter by hand first, and compare.

## Write your answers

Your working folder already has `answers.md`, with these questions. Read them before you
start, so that you know what to look for. Write your answers in the file:

````markdown
# Rectangle Area: my answers

## 1. Before the extra rule: for the call with width 6 and height 4, write the value of each parameter during the call, the value that the function returns, and the variable that keeps it.


## 2. After the extra rule: which perimeter does the page show for 6 by 4, 5 by 3 and 0 by 4? Write the line after `return` in your perimeter function.


## 3. A classmate wrote the perimeter function like this. For 6 by 4, it returns `16`, not `20`. Why? What do you change?

```php
function calculate_rectangle_perimeter($width, $height)
{
    return 2 * $width + $height;
}
```


## 4. The area of 0 by 4 is 0, but the perimeter is not 0. Why does the 0 change one result to 0 and not the other?


## 5. A classmate wrote the area line in the page as `<p>Area: <?= calculate_rectangle_area(6, 4) ?></p>`. The page shows the right area. What goes wrong if someone changes `$width` to `5`?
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
