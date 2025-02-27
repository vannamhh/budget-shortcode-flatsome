# VN Budget Shortcode

A WordPress plugin that adds a custom budget display shortcode for Flatsome theme's UX Builder.

## Description

VN Budget Shortcode is a WordPress plugin that integrates with the Flatsome theme's UX Builder to provide a customizable budget display element. It's perfect for showing pricing, course durations, and session information in a clean, organized format.

## Features

- Fully integrated with Flatsome UX Builder
- Customizable budget display
- Responsive design
- Supports:
  - Custom subtitle
  - Price display with VNĐ currency
  - Session count
  - Hours per session
  - Gap adjustment
  - Custom padding
  - Visibility controls
  - CSS class customization

## Installation

1. Download the plugin
2. Upload to your WordPress site
3. Activate the plugin through the 'Plugins' menu in WordPress
4. The new element will appear in Flatsome's UX Builder under the 'Content' category

## Usage

### UX Builder

1. Open Flatsome's UX Builder
2. Look for "VN Budget" in the Content elements
3. Drag and drop the element into your page
4. Customize the following options:
   - Subtitle
   - Budget amount
   - Number of sessions
   - Hours per session
   - Gap between elements
   - Padding
   - Visibility settings
   - Custom CSS classes

### Shortcode

You can also use the shortcode directly:

```php
[vn_budget 
    subtitle="Tiêu chuẩn"
    price="1000000"
    session="4"
    hours="3"
    gap="1.6rem"
    padding="20px"
    class="custom-class"
    visibility=""
]
```

## Requirements

- WordPress 5.0 or higher
- Flatsome Theme 3.0 or higher
- PHP 7.0 or higher

## Changelog

### 1.0.0
- Initial release
- Added basic budget display functionality
- Integrated with Flatsome UX Builder
- Added customization options

## Credits

Developed by Van Nam - [WP Mastery Now](https://wpmasterynow.com)

## License

This project is licensed under the GPL v2 or later.