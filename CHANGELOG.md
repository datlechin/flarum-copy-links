# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Changed

- **Breaking:** Requires Flarum 2.0.
- **Breaking:** The translation key `datlechin-copy-links.forum.copy_link_button` is split into `datlechin-copy-links.forum.discussion_controls.copy_link_button`, `datlechin-copy-links.forum.post_controls.copy_link_button` and `datlechin-copy-links.forum.user_controls.copy_link_button`.
- **Breaking:** The translation key `datlechin-copy-links.forum.link_copied_message` is renamed to `datlechin-copy-links.forum.copy_link.copied_message`.

### Fixed

- Copied links use the forum URL instead of the address the page was opened from.
- An error is shown when the link could not be copied, instead of the success message.

[Unreleased]: https://github.com/datlechin/flarum-copy-links/compare/v2.0.0-beta.1...HEAD
