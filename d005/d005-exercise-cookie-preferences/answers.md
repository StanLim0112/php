# Cookie Preferences: my answers

## 1. Before the extra rules: for Save dark, write the requests that the browser sends. In which request does `$_COOKIE['theme_preference']` have the value `'dark'` for the first time?

When the member clicks **Save dark**, the browser sends two requests: first a `POST` request to `index.php` (which triggers `setcookie('theme_preference', 'dark', time() + 3600, '/')` and responds with a `302` redirect to `index.php`), and then a redirected `GET` request to `index.php`. `$_COOKIE['theme_preference']` has the value `'dark'` for the first time in that second request—the redirected `GET` request.

## 2. After the extra rules: write your calculation for 30 days, and the end time that the Application tab shows for it.

The 30-day lifetime is `60 * 60 * 24 * 30` (`2592000` seconds), passed as `time() + $thirtyDays` (or `time() + 60 * 60 * 24 * 30`). In Chrome DevTools under **Application → Cookies → `http://localhost:8000`**, the **Expires / Max-Age** column shows the exact GMT date/time about 30 days after the request (for example, `2027-01-20T13:15:00.000Z` if set on `2026-12-21` at `21:15 +08` / `13:15 GMT`

## 3. A classmate wrote the Clear call like this. After Clear, the page still says "Dark theme preference saved.". Why?

```php
setcookie('theme', '', time() - 3600, '/');
```

The classmate used the wrong cookie name (`'theme'` instead of `'theme_preference'`). Because cookie deletion requires matching both the name and path (`'/'`), the browser leaves `theme_preference` intact, so the next request still sends `theme_preference=dark` and displays `"Dark theme preference saved."`.

## 4. Another classmate wants a shorter page, and writes `<p>Saved: <?= $_COOKIE['theme_preference'] ?></p>`. What can a member make the page show? Why is that a problem?

A member can edit `theme_preference` in browser developer tools to any text—including HTML or script tags (such as `<script>...</script>`)—and make the page render that arbitrary output directly. That is a reflected/stored cross-site scripting (XSS) vulnerability because untrusted client-controlled input is echoed straight into the HTML without allow-list validation or escaping (`htmlspecialchars()`).

## 5. The lesson kept the practice target in a session, and this exercise keeps the look in a cookie. Where is the value kept in each case? Which of the two can the member change in the developer tools?

In the session lesson, the value is kept on the server (with only the session ID stored in a browser cookie), whereas in this cookie exercise, the value itself is kept in the browser as a cookie. The member can change the cookie value in developer tools; they cannot directly edit the session value stored on the server.
