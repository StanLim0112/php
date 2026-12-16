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
