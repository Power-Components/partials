# Livewire Partials

Livewire Partials provide a structured and explicit way to update **specific DOM fragments** of a Livewire component instead of re-rendering the entire component tree.  
This is especially useful for complex components such as data tables, where partial updates significantly improve performance and user experience.

`📚` Learn more in our [Documentation](https://powercomponents.netlify.app/partials/).

---

## Requirements

- PHP 8.3+
- Livewire ^4.0

---

## Installation

```bash
composer require power-components/partials
```

Then follow the [setup guide](https://powercomponents.netlify.app/partials/#installation) to load the JavaScript bridge and configure the package.

---

## Credits

- Created by [Luan Freitas](https://twitter.com/luanfreitasdev)

[Dan Harrin](https://github.com/danharrin) proposed the original concept of the partials.
The code for this package is based on the code he kindly shared with us.

<sup><b>Notice of Non-Affiliation and Disclaimer:</b> Partials are not affiliated with, associated with, endorsed by, or in any way officially connected with the <a href="https://laravel-livewire.com" target="_blank">Laravel Livewire</a> - copyright by Caleb Porzio. Laravel is a trademark of Taylor Otwell.</sup>
