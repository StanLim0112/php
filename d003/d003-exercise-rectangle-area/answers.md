# Rectangle Area: my answers

## 1. Before the extra rule: for the call with width 6 and height 4, write the value of each parameter during the call, the value that the function returns, and the variable that keeps it.

- Call with width 6 and height 4: During the call, `$width` is `6` and `$height` is `4`, the function returns `24`, and the variable `$area` stores that returned value.

## 2. After the extra rule: which perimeter does the page show for 6 by 4, 5 by 3 and 0 by 4? Write the line after `return` in your perimeter function.

- Perimeters and return expression: For `6` by `4`, `5` by `3`, and `0` by `4`, the page shows perimeters of `20`, `16`, and `8`, and the line after `return` in `calculate_rectangle_perimeter` is `($width + $height) * 2;`.

## 3. A classmate wrote the perimeter function like this. For 6 by 4, it returns `16`, not `20`. Why? What do you change?

```php
function calculate_rectangle_perimeter($width, $height)
{
    return 2 * $width + $height;
}
```

- Why it returns `16` and what to change: Because `*` runs before `+`, it evaluates `(2 * 6) + 4` (`12 + 4 = 16`) instead of adding `$width` and `$height` first; change the return line to `return ($width + $height) * 2;`.

## 4. The area of 0 by 4 is 0, but the perimeter is not 0. Why does the 0 change one result to 0 and not the other?

- Why area is `0` but perimeter is not for `0` by `4`: Area multiplies `$width` and `$height`, and any number multiplied by `0` is `0` (`0 * 4 = 0`), whereas perimeter adds `$width` and `$height` first (`0 + 4 = 4`) before multiplying by `2` to get `8`.

## 5. A classmate wrote the area line in the page as `<p>Area: <?= calculate_rectangle_area(6, 4) ?></p>`. The page shows the right area. What goes wrong if someone changes `$width` to `5`?

- Hardcoded arguments when `$width` changes to `5`: Because the call hardcodes `6` and `4` instead of using `$width` and `$height`, changing `$width` to `5` does not update the result, leaving `Area: 24` out of sync with the new width; call `calculate_rectangle_area($width, $height)` instead.
