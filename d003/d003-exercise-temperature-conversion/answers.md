# Temperature Conversion: my answers

## 1. Before the extra rule: write the steps of the calculation for `celsius_to_fahrenheit(20)`, from `$celsius` to the returned value.

- Steps for `celsius_to_fahrenheit(20)`: `$celsius` is `20`, so `20 * 9` gives `180`, dividing by `5` gives `36`, and adding `32` gives `68`, which the function returns.


## 2. After the extra rule: which Celsius values does the page show for 212, 32 and 98.6 F? Why does the call need its own variable `$fahrenheitInput`, and not `$celsius`?

- Celsius values and why `$fahrenheitInput` is used: For `212`, `32`, and `98.6` F, the page shows `100`, `0`, and `37` C; it uses `$fahrenheitInput` instead of `$celsius` because `$celsius` holds the Celsius input for the first conversion and keeping a separate variable avoids mixing up or overwriting that value.

## 3. A classmate wrote the conversion without parentheses: `return $fahrenheit - 32 * 5 / 9;`. For 212 F, the page shows about 194.2, not 100. Why? What do you change?

- Why it shows about `194.2` and what to change: Because `*` and `/` happen before `-`, it calculates `212 - (32 * 5 / 9)` (`212 - 17.777...` ≈ `194.2`) instead of subtracting `32` first; change the return line to `return ($fahrenheit - 32) * 5 / 9;`.

## 4. A classmate wants to show 37 C. They change the call to `celsius_to_fahrenheit(37)`, but the page still shows "0 C equals 98.6 F.". Why is the first number wrong? What do you change?

- Why the first number is wrong and what to change: The HTML echoes `$celsius`, which still holds `0`, while calling `celsius_to_fahrenheit(37)` directly returns `98.6` without changing `$celsius`; set `$celsius = 37;` and call `celsius_to_fahrenheit($celsius)` so both values stay in sync.

## 5. Look at `-40`. Why is `-40` C the same as `-40` F? Use the calculation of the contract to explain it.

- Why `-40` C equals `-40` F: Using `($celsius * 9 / 5) + 32` with `$celsius = -40`, `-40 * 9` is `-360`, `-360 / 5` is `-72`, and `-72 + 32` returns `-40`, so the converted Fahrenheit value matches the original `-40` C.
