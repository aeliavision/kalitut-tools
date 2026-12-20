# KaliTut Tools

Official companion repository for the [KaliTut tools hub](https://kalitut.com/tools/).

## Free online tools

- [Kali Linux APT error diagnostic](https://kalitut.com/kali-linux-apt-error-diagnostic/) — troubleshooting guidance; remove sensitive information from diagnostic inputs.
- [Subnet CIDR calculator](https://kalitut.com/subnet-cidr-calculator/) — IPv4 subnet calculations, including /31 and /32.
- [Raspberry Pi GPIO pinout explorer](https://kalitut.com/raspberry-pi-gpio-pinout-explorer/) — 40-pin reference; observe voltage and electrical safety limits.
- [Linux Wi-Fi adapter compatibility database](https://kalitut.com/linux-wifi-adapter-compatibility-database/) — initial 20 documentation-based records. These are not independent hardware tests or guarantees of monitor-mode support.

### Linux administration

- [chmod Calculator](https://kalitut.com/chmod-calculator/)
- [Umask Calculator](https://kalitut.com/umask-calculator/)
- [Crontab Generator](https://kalitut.com/crontab-generator/)
- [Systemd Service Generator](https://kalitut.com/systemd-service-generator/)
- [Linux Command Explorer](https://kalitut.com/linux-command-explorer/)
- [Disk Usage Analyzer](https://kalitut.com/linux-disk-usage-analyzer/)
- [fstab Generator](https://kalitut.com/fstab-generator/)
- [Number Base Converter](https://kalitut.com/number-base-converter/)
- [File Checksum Calculator](https://kalitut.com/file-checksum-calculator/)

### Networking and hosting

- [SSH Connection Diagnostic](https://kalitut.com/ssh-connection-diagnostic/)
- [Subnetting Practice Trainer](https://kalitut.com/subnetting-practice-trainer/)
- [NGINX Configuration Generator](https://kalitut.com/nginx-configuration-generator/)
- [Docker Compose Generator](https://kalitut.com/docker-compose-generator/)
- [Wireshark Filter Builder](https://kalitut.com/wireshark-filter-builder/)
- [UFW Firewall Rule Generator](https://kalitut.com/ufw-firewall-rule-generator/)
- [TCP/UDP Port Reference](https://kalitut.com/tcp-udp-port-reference/)

### Security and Raspberry Pi

- [Raspberry Pi Boot Diagnostic](https://kalitut.com/raspberry-pi-boot-diagnostic/)
- [Linux Security Hardening Checklist](https://kalitut.com/linux-security-hardening-checklist/)
- [Kali Linux USB Boot Assistant](https://kalitut.com/kali-linux-usb-boot-assistant/)
- [Security Lab Resource Calculator](https://kalitut.com/security-lab-resource-calculator/)

## Contributions

Report corrections through repository issues, preferably with primary-source documentation. Do not include credentials, personal information or private diagnostic logs.

## Release status

Wi-Fi dataset 0.2.0 and the 40-pin GPIO reference are available in [JSON and CSV formats](data/). See [sources](SOURCES.md) and [dataset licensing](DATA-LICENSE.md). The [WordPress plugin source release candidate v0.2.0](plugin/kalitut-tools/) is available under GPL-2.0-or-later for original code. The live directory now contains 24 utilities. All 50 production source files (PHP, CSS, 46 JavaScript assets and two JSON datasets) were compared with the repository on 2026-12-20. The production and repository plugin headers are aligned at 0.2.0; this is a release candidate, not a qualified packaged release. Standalone installation, browser acceptance testing and a packaged release remain pending. Generated configurations should be reviewed and validated before deployment.
