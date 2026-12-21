# E08: Cookie Preferences

The club page will get a light and a dark look. A member chooses one, and the page remembers the
choice. In the lesson, a session kept the value on the server, and the browser kept only the
session id in a cookie. In this exercise, the page keeps the value itself in a cookie of its own,
in the browser. This README teaches the new part, cookies, before you write the code.

The exercise does not change the colours of the page yet. The page only says which look the member
saved.

## What you practise

- Giving the browser a cookie with `setcookie()`, and removing it again.
- Reading a cookie from `$_COOKIE` in a later request.
- Accepting only the allowed values of a cookie.
- Answering each change with a redirect.

## Make your working folder

1. Copy the folder `d005-exercise-cookie-preferences` to a
   place outside the lesson folder. This is your working folder for the exercise. It has three
   files: `README.md`, these instructions, `index.php`, the starter code, and `answers.md`, the questions that you answer.
2. Open `d005-exercise-cookie-preferences` in VS Code, and open the terminal with `` Ctrl+` ``.
3. Run `php -S localhost:8000`, and open `http://localhost:8000` in your browser.

If another server still runs on port 8000, stop it first with `Ctrl+C` in its terminal. If you
want to start again, copy the folder again.

## Give the browser a cookie

`setcookie()` adds a cookie to the head of the response. The browser keeps it, and sends it back
with each later request to the site:

~~~php
setcookie('theme_preference', 'dark', time() + 3600, '/');
~~~

The four arguments are:

1. `'theme_preference'`: the name of the cookie.
2. `'dark'`: its value. A cookie value is always a string.
3. `time() + 3600`: when the cookie ends. `time()` is the time now, in seconds. 3600 seconds is
   one hour, so the browser deletes the cookie one hour from now.
4. `'/'`: the **path**. With `/`, the browser sends the cookie with every request to the site.

The response then has this line in its head:

~~~text
Set-Cookie: theme_preference=dark; expires=Sat, 12 Dec 2026 10:27:36 GMT; Max-Age=3600; path=/
~~~

The time is in GMT, so it is 8 hours earlier than the time in Malaysia.

As with `header()` in the lesson, `setcookie()` must come before all HTML.

## A cookie arrives with the next request

PHP puts the cookies of a request into the array `$_COOKIE`. A cookie that the page sets now is
not in `$_COOKIE` yet: `$_COOKIE` holds what the browser sent with this request, and the browser
did not have the cookie then. The browser sends it with the next request. That is one more reason
for the redirect after `setcookie()`: the redirected GET brings the new cookie back.

~~~php
setcookie('theme_preference', 'dark', time() + 3600, '/');
header('Location: index.php');
exit;
~~~

## Remove a cookie

To remove a cookie, give it again, with an end time in the past, and with the same name and the
same path:

~~~php
setcookie('theme_preference', '', time() - 3600, '/');
~~~

The browser then deletes it. With another name or another path, the browser sees a different
cookie, and keeps the old one.

## Never trust a cookie

The session id of the lesson was safe from changes: the value stayed on the server. A cookie of
the page is different. The member can change its value in the developer tools, to any text. So the
page accepts only the values that it knows, and it never writes the cookie value into the page.

## The starter code

Open the page before you change anything. It shows "No saved theme preference." and the buttons
**Save light**, **Save dark** and **Clear**. The starter already reads the action, redirects after
each button, and chooses one of three fixed messages. You write five parts, in place of the
`// TODO` comments and the `false /* TODO: ... */` conditions:

1. The `setcookie()` call for `light`, for one hour, with the path `/`.
2. The `setcookie()` call for `dark`, in the same way.
3. The `setcookie()` call that removes the cookie, for Clear.
4. The condition that accepts the cookie value `light`.
5. The condition that accepts the cookie value `dark`.

Keep the messages and the HTML as they are.

## What the page must show

| What the member does | Cookie sent with the next request | Message |
| --- | --- | --- |
| Opens the page for the first time | none | No saved theme preference. |
| Save light | `theme_preference=light` | Light theme preference saved. |
| Save dark | `theme_preference=dark` | Dark theme preference saved. |
| Reloads the page | `theme_preference=dark` | Dark theme preference saved. |
| Changes the cookie value to `blue` | `theme_preference=blue` | No saved theme preference. |
| Clear | none | No saved theme preference. |

Test each row in this order. Look at the cookie in the developer tools after each step:

1. Right-click the page, select **Inspect**, and select the **Application** tab.
2. Under **Cookies**, select `http://localhost:8000`.
3. Find the row `theme_preference`. Check its value, its path, and its end time in the
   **Expires / Max-Age** column.

For the `blue` row, double-click the value of `theme_preference` in that table, type `blue`, and
press Enter. Then reload the page.

## If you get stuck

Try each step yourself first. After you read a hint, change your code yourself and reload the
page.

<details>
<summary>The Application tab shows the cookie, but the message does not change</summary>

The cookie arrives. Check the two conditions that accept a value: does each one compare
`$_COOKIE['theme_preference']` with exactly one value?

</details>

<details>
<summary>Clear does not remove the cookie</summary>

Compare your Clear call with the two others: is the name the same, letter by letter? Is the path
the same? Is the end time in the past?

</details>

If the hints do not help, show your instructor three things: what you expected the page to show,
what it shows, and the line of code that you are looking at. Ask for a question that helps you
find the problem.

## Extra rules

Do this part after all the rows of the table are right, and after you answer question 1 in
`answers.md`.

The club adds a third look for members who need strong colours, and keeps the choice longer:

- A fourth button **Save high contrast**, with `name="action"` and `value="contrast"`. It saves
  the cookie value `contrast`, then redirects.
- With the cookie value `contrast`, the page shows "High contrast theme preference saved.".
- All three values now last 30 days, not one hour. Write the end time as a calculation of
  seconds, as in `time() + 3600`.

Then test all the rows of the table again, and the new button. This part gives no expected
results: check each message and the end time in the Application tab yourself.

## Write your answers

Your working folder already has `answers.md`, with these questions. Read them before you
start, so that you know what to look for. Write your answers in the file:

````markdown
# Cookie Preferences: my answers

## 1. Before the extra rules: for Save dark, write the requests that the browser sends. In which request does `$_COOKIE['theme_preference']` have the value `'dark'` for the first time?


## 2. After the extra rules: write your calculation for 30 days, and the end time that the Application tab shows for it.


## 3. A classmate wrote the Clear call like this. After Clear, the page still says "Dark theme preference saved.". Why?

```php
setcookie('theme', '', time() - 3600, '/');
```


## 4. Another classmate wants a shorter page, and writes `<p>Saved: <?= $_COOKIE['theme_preference'] ?></p>`. What can a member make the page show? Why is that a problem?


## 5. The lesson kept the practice target in a session, and this exercise keeps the look in a cookie. Where is the value kept in each case? Which of the two can the member change in the developer tools?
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
