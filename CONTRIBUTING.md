# Contributing to Quiet Gazette

Use a local WordPress installation with synthetic data. Keep changes focused and open a pull request with a description of the user-visible behavior, WordPress and PHP versions, and checks performed. For layout changes, include desktop and mobile screenshots.

- Check PHP files with `php -l` and scripts with `node --check`. Test the affected template with keyboard navigation and with JavaScript disabled.
- For block changes, run `wp eval-file wp-content/themes/quiet-gazette/tests/block-editor.php` on a local installation. Insert all Quiet Gazette patterns, save and reopen a page, then check the block widths and any validation errors.
- For channel changes, activate Quiet Gazette in a local environment and run `wp eval-file wp-content/themes/quiet-gazette/tests/social-profiles.php` from the WordPress root. The test uses in-memory filters.
- Use the `quiet-gazette` text domain. Update the POT with WP-CLI, including the palette and font contexts in theme.json. Update the PO catalog and compile it with `wp i18n make-mo languages/ru_RU.po languages/ru_RU.mo`.
- Run `python scripts/build-release.py` from the repository root, install the generated ZIP on a fresh site, and check the theme with Theme Check.
- Keep personal data, credentials, site exports and local configuration out of issues, screenshots and commits.

Contributions use the same GPL-2.0-or-later license as the theme.
