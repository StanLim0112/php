# E05: Temperature Conversion

The weather page of the coding club (from E03) gets its temperatures in degrees Celsius. A club
member from the United States reads temperatures in degrees Fahrenheit. In this exercise, you
write the function that converts Celsius to Fahrenheit, and the page shows both values.

## What you practise

- Writing a calculation with a parameter after `return`.
- The order of `*`, `/` and `+`.
- Predicting the result of a call, then testing it.

## Make your working folder

1. Copy the folder
   `d003-exercise-temperature-conversion` to a place
   outside the lesson folder. This is your working folder for the exercise. It has three files:
   `README.md`, these instructions, `index.php`, the starter code, and `answers.md`, the questions that you answer.
2. Open `d003-exercise-temperature-conversion` in VS Code, and open the terminal with
   `` Ctrl+` ``.
3. Run `php -S localhost:8000`, and open `http://localhost:8000` in your browser.

If another server still runs on port 8000, stop it first with `Ctrl+C` in its terminal. If you
want to start again, copy the folder again.

## The starter code

Open the page before you change anything. It shows "0 C equals 0 F.". The function and the call
are in place, but the function returns `0` for every temperature:

~~~php
return 0; // TODO: use the contract's calculation.
~~~

The text after `//` is a comment: PHP does not run it. Replace `0` with the calculation of the
contract, and delete the comment.

## The contract

~~~text
Name: celsius_to_fahrenheit
Parameter: $celsius
Return: ($celsius * 9 / 5) + 32
~~~

## What the page must show

With the starter value `0`, the page shows "0 C equals 32 F.".

Then test these values of `$celsius`. Before you reload, calculate each result by hand:

| Celsius | Fahrenheit |
| ---: | ---: |
| 0 | 32 |
| 100 | 212 |
| 20 | 68 |
| -40 | -40 |

Put the starter value back at the end: `0`.

## If you get stuck

Try each step yourself first. After you read a hint, change your code yourself and reload the
page.

<details>
<summary>The page still shows "0 F" for every value</summary>

Check that you saved the file, and that the `return` line has the calculation in place of `0`.

</details>

<details>
<summary>100 shows a wrong number</summary>

Calculate the contract by hand, one step at a time: `100 * 9` first, then `/ 5`, then `+ 32`.
Compare each step with your line.

</details>

If the hints do not help, show your instructor three things: what you expected the page to show,
what it shows, and the line of code that you are looking at. Ask for a question that helps you
find the problem.

## Extra rules

Do this part after the four values give the right result, and after you answer question 1 in
`answers.md`.

The member from the United States also sends temperatures to the club, in Fahrenheit. Add the
conversion in the other direction to the same page:

- A second function, `fahrenheit_to_celsius`, with the parameter `$fahrenheit`. It returns
  `($fahrenheit - 32) * 5 / 9`.
- A variable `$fahrenheitInput` with the value `212` in the PHP block, and a call that keeps the
  result in a variable `$celsiusResult`.
- A new paragraph below the first one: "212 F equals 100 C.", with both values from the
  variables.

Then test the values `212`, `32` and `98.6` for `$fahrenheitInput`. This part gives no expected
results: calculate each one by hand first, and compare.

## Write your answers

Your working folder already has `answers.md`, with these questions. Read them before you
start, so that you know what to look for. Write your answers in the file:

````markdown
# Temperature Conversion: my answers

## 1. Before the extra rule: write the steps of the calculation for `celsius_to_fahrenheit(20)`, from `$celsius` to the returned value.


## 2. After the extra rule: which Celsius values does the page show for 212, 32 and 98.6 F? Why does the call need its own variable `$fahrenheitInput`, and not `$celsius`?


## 3. A classmate wrote the conversion without parentheses: `return $fahrenheit - 32 * 5 / 9;`. For 212 F, the page shows about 194.2, not 100. Why? What do you change?


## 4. A classmate wants to show 37 C. They change the call to `celsius_to_fahrenheit(37)`, but the page still shows "0 C equals 98.6 F.". Why is the first number wrong? What do you change?


## 5. Look at `-40`. Why is `-40` C the same as `-40` F? Use the calculation of the contract to explain it.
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
