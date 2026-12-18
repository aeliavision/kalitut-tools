# KaliTut Tools 0.1.5

Requires WordPress and PHP 8.0 or newer. Copy the kalitut-tools directory into wp-content/plugins/ on a staging site, then activate KaliTut Tools. Add the desired shortcode to a page:

- `[kalitut_apt_diagnostic]`
- `[kalitut_cidr_calculator]`
- `[kalitut_pi_pinout]`
- `[kalitut_wifi_directory]`

Original code: GPL-2.0-or-later (https://www.gnu.org/licenses/gpl-2.0.html). See ../../DATA-LICENSE.md for separate dataset terms and ../../SOURCES.md for provenance. Third-party rights are excluded from the dataset grant.

The plugin processes tool inputs locally; other site scripts may behave differently. Remove sensitive data before entering logs. Wi-Fi records are documentation-based, not hardware tests. GPIO signals are 3.3 V only; disconnect power before wiring.

Source snapshot from production 0.1.5; standalone installation testing and packaged release are pending.
