# VN Budget Shortcode

A WordPress plugin that adds a course price and duration element to the UX Builder, for training sites built with the [Flatsome](https://uxthemes.com) theme.

## Features

- **VN Budget** element: shows a subtitle, the price per student in Vietnamese dong (VNĐ) and the course duration.
- Calculates the total hours from the number of sessions and the hours per session.
- Options for gap, padding, CSS class and visibility.
- Also works as a shortcode.

## Requirements

- WordPress
- Flatsome theme, active. It provides the UX Builder and the styles the element uses.

## Installation

1. Download this repository and place it in `wp-content/plugins/budget-shortcode-flatsome`.
2. Activate **VN Budget Shortcode** from the Plugins screen.

## Usage

### UX Builder

1. Open a page in the UX Builder.
2. Add **VN Budget** from the Content category.
3. Set the price, sessions and hours.

### Shortcode

```
[vn_budget subtitle="Standard" price="1000000" session="4" hours="3"]
```

This shows:

> Standard
>
> **1,000,000 VNĐ**/học viên
>
> 4 buổi x 3 giờ = 12.0 giờ

| Attribute | Default | Description |
| --- | --- | --- |
| `subtitle` | `Tiêu chuẩn` | Text above the price |
| `price` | | Price in VNĐ, digits only |
| `session` | `1` | Number of sessions |
| `hours` | `1` | Hours per session, for example `1.5` |
| `gap` | `1.6rem` | Space between the lines |
| `padding` | | CSS padding |
| `class` | | Extra CSS class |
| `visibility` | | A Flatsome visibility class such as `hide-for-small` |

### Good to know

- Write the price without separators. `1,000,000` is read as `1`.
- The price line is left out when the price is empty or `0`.
- Fewer than 1 session or 1 hour is counted as 1.
- The text around the numbers is in Vietnamese: `học viên` (student), `buổi` (session) and `giờ` (hour). The currency is always VNĐ.

## Changelog

### 1.0.0

- Initial release.

## Author

Hoang Nam (https://github.com/vannamhh)

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).
