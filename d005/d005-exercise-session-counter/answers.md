# Session-Based Counter: my answers

## 1. Before the extra rules: for the second check-in, write the requests that the terminal shows, and the value of `$_SESSION['check_ins']` before and after each request.

The terminal shows `[302]: POST /` followed by `[200]: GET /index.php`. Before `POST /`, `$_SESSION['check_ins']` is `1` and after it is `2`; before `GET /index.php`, `$_SESSION['check_ins']` is `2` and after it remains `2`.

## 2. After the extra rules: what does your code do for Undo when the count is 0? Write the lines that stop the count from going below 0.

When the count is `0` (or `check_ins` is not set yet), Undo leaves `$_SESSION['check_ins']` unchanged and redirects back to `index.php` without decrementing.

```php
if (isset($_SESSION['check_ins']) && $_SESSION['check_ins'] > 0) {
  $_SESSION['check_ins'] =$_SESSION['check_ins'] - 1;
}
```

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

The page shows Check-ins: 1 after one check-in (and stays stuck at `1` on later check-ins). `$checkIns` is not defined until after the `if ($action === 'increment')` block, so `$checkIns + 1` raises an undefined-variable warning, treats `$checkIns` as `0`, stores `1` in `$_SESSION['check_ins']`, and redirects to `index.php` where that value is read back.

## 4. Another classmate wrote `$_SESSION['check_ins'] = 0;` for Clear, in place of `unset()`. Does the page show the same thing? What is different in the session?

Yes, the page still shows Check-ins: 0, because both paths result in `$checkIns` being `0`. In the session, `$_SESSION['check_ins'] = 0;` keeps the `check_ins` key with value `0` (`isset($_SESSION['check_ins'])` is `true`), whereas `unset($_SESSION['check_ins']);` removes the key completely (`isset($_SESSION['check_ins'])` is `false`).

## 5. The page counts check-ins per browser. A member checks in on their phone and on their laptop on the same day. What does each device show? Is that a problem for the club?

Each device shows 1 check-in because the session is tied to each browser's own `PHPSESSID` cookie rather than the member's account. That is a problem for the club if it wants one accurate total per member across devices (or daily check-in limits), though it is fine for a quick per-browser counter with no login.
