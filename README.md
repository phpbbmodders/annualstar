# Annual Star

[![Tests](https://github.com/phpbbmodders/annualstar/actions/workflows/tests.yml/badge.svg)](https://github.com/phpbbmodders/annualstar/actions/workflows/tests.yml) [![Lint](https://github.com/phpbbmodders/annualstar/actions/workflows/lint.yml/badge.svg)](https://github.com/phpbbmodders/annualstar/actions/workflows/lint.yml)

Shows a star for each member's years of membership in their posts and profile: one star with the number of years, or one star per year.

## Features

- A star in each post's author details and on the member's profile, once they have been registered for a year.
- Two display styles, chosen in the ACP: one star with the number of years in it (the default), or one star for each year.
- An optional limit on the number of stars in the one-star-per-year style. Past the limit the rest show as "+N"; 0 means no limit.
- The star's colour changes at 5, 10 and 20 years.
- Screen readers announce "N years of membership" instead of reading the icons.

## Screenshots

<a href="docs/images/screenshots/annualstar-single.png"><img src="docs/images/screenshots/annualstar-single.png" alt="Four posts' author details, each with one star holding the number 23, 12, 7 or 2, in four shades of blue" width="440" height="106"></a>

<a href="docs/images/screenshots/annualstar-per-year-limit.png"><img src="docs/images/screenshots/annualstar-per-year-limit.png" alt="The same posts in the one-star-per-year style with a limit of 10: 10 stars and +13, 10 stars and +2, 7 stars and 2 stars" width="440" height="106"></a>

<a href="docs/images/screenshots/annualstar-acp-settings.png"><img src="docs/images/screenshots/annualstar-acp-settings.png" alt="The Annual Star settings page with the display style and the maximum number of stars" width="440" height="84"></a>

More, with captions: [all screenshots](docs/images/screenshots/README.md).

## Requirements

- phpBB 3.3.19 or later
- PHP 8.1 or later

## Installation

1. Download the extension and copy it to `ext/phpbbmodders/annualstar/`, or clone it there:
   ```
   git clone https://github.com/phpbbmodders/annualstar.git ext/phpbbmodders/annualstar/
   ```
2. Enable **Annual Star** in **ACP → Customise → Manage extensions**.
3. Optionally choose the display style in **ACP → Extensions → Annual Star → Annual Star settings**.

## Updating

1. Disable **Annual Star** in **ACP → Customise → Manage extensions**.
2. Delete the extension's files from `ext/phpbbmodders/annualstar/`.
3. Upload the new files to the same place.
4. Enable the extension again.

### Upgrading from `rmcgirr83/annualstar`

Annual Star used to install as `rmcgirr83/annualstar`. That version stored no settings or data, so there is nothing to move:

1. In **ACP → Customise → Manage extensions**, disable the old Annual Star.
2. Upload this version to `ext/phpbbmodders/annualstar/` and enable it. It refuses to enable while the old one is enabled.
3. Delete the `ext/rmcgirr83/annualstar/` folder and purge the cache.

## Contributing

Contributions are welcome!

- **Bug reports**: [Open an issue](https://github.com/phpbbmodders/annualstar/issues).
- **Everything else** (questions, feature requests, ideas, general discussion): [Use Discussions](https://github.com/orgs/phpbbmodders/discussions), or the [community forum](https://www.phpbbmodders.com/community/).
- Pull requests are welcome for bug fixes or discussed features.

## Acknowledgments

- Original extension by Rich McGirr ([RMcGirr83](https://github.com/rmcgirr83)), based on the phpBB 3.0 Annual Stars MOD by phpbbmodders.net.
- Code review, bug fixes, and documentation assisted by [Claude](https://www.anthropic.com/claude).

## License

This extension is licensed under the **GNU General Public License v2.0**.

See [license.txt](license.txt) for more information.
