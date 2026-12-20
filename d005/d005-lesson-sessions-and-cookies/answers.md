# Sessions and cookies: my answers

One to three sentences for each answer is enough.

## 1. A member opens this page, selects Like twice, then opens the page in a private window. What does each window show? Write the requests that the browser sends, with their methods.

```php
<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_SESSION['likes'])) {
        $_SESSION['likes'] = $_SESSION['likes'] + 1;
    } else {
        $_SESSION['likes'] = 1;
    }
    header('Location: index.php');
    exit;
}

$likes = 0;
if (isset($_SESSION['likes'])) {
    $likes = $_SESSION['likes'];
}
?>
<p>Likes: <?= $likes ?></p>
<form method="post">
  <button>Like</button>
</form>
```

The normal window shows `Likes: 2`, and the private window shows `Likes: 0` because a private window does not share the normal window's `PHPSESSID` cookie and starts a new, empty session.

- Normal window requests: `GET`, `POST`, `GET`, `POST`, `GET`
- Private window request: `GET`

## 2. A classmate removed the two lines `header('Location: index.php');` and `exit;` from the page of question 1. The page still counts. What happens when the member selects Like and then reloads with the reload button?

Without the redirect, the browser's last request is still the `POST` from clicking `Like`, so reloading asks to resubmit the form. If the member confirms, the `POST` runs again, incrementing `$_SESSION['likes']` by 1 and showing one more like.

## 3. A classmate made the page of the section "Remember a value with a session", with no redirect, but forgot `session_start();`. Right after Save 30 minutes, the page shows 30. When they open the page again, it shows 0, and PHP shows no message. Why does it work for one request, and not for the next one?

Without `session_start()`, `$_SESSION` is just an ordinary local array for that single request, so PHP does not load or save any session data across requests. On the `POST` request, `$_SESSION['practice_target'] = 30;` still runs and renders `30` in that response, then the array disappears when the request ends; on the next visit, `isset($_SESSION['practice_target'])` is false, so `$practiceTarget` stays `0` with no warning.

## 4. A classmate says: "The session keeps the target in the browser, so the member can change it in the developer tools." Is that right? What does the browser keep, and what does the server keep?

No, that is not right: the browser keeps only the session ID (`PHPSESSID` cookie), while the server keeps the session values (such as `practice_target`). Changing or deleting `PHPSESSID` in developer tools cannot directly edit `practice_target` on the server; at most, it switches the browser to a different or empty session.

## 5. A club member saved 30 on the computer in the lab. At home, on their own laptop, the page shows 0. Why? What would the club need to show the same target on both computers?

A session only remembers values for one browser and device via its `PHPSESSID` cookie, so the laptop has no cookie matching the lab session and starts with an empty session (`0`). To show the same target on both computers, the club would need member accounts (login) and a database on the server to store each member's target by account.
