/* SPDX-License-Identifier: GPL-2.0-or-later */
(function (root, factory) {
  const api = factory();
  if (typeof module === 'object' && module.exports) module.exports = api;
  else root.KaliTutAPT = api;
})(typeof globalThis !== 'undefined' ? globalThis : this, function () {
  'use strict';
  const rules = [
    ['dns', /temporary failure resolving|could not resolve|name or service not known|failure in name resolution/i, 'DNS resolution failure', 'Check your network connection and DNS configuration. Try getent hosts http.kali.org; a failure points to name resolution, not necessarily an invalid repository.'],
    ['signature', /no_pubkey|expkeysig|expired signature|missing key|signatures? (?:could not|couldn.t) be verified|sqv.*(?:key|signature)|public key is not available/i, 'Signing-key or verification issue', 'Check the system clock, installed kali-archive-keyring and official Kali signing-key recovery guidance. Do not disable signature checks.'],
    ['release', /does not have a release file|no release file|repository .* is not signed|404 not found/i, 'Repository or mirror issue', 'Inspect the configured URI and suite. Check whether the mirror is supported, whether the branch exists and whether the error is for Kali or a third-party repository. Do not bypass authentication.'],
    ['hash', /hash sum mismatch|file has unexpected size/i, 'Index integrity or mirror synchronization issue', 'Retry later after checking the mirror status and network. Do not bypass checksum verification.'],
    ['lock', /could not get lock|unable to acquire.*lock|is another process using it|held by process/i, 'APT is locked', 'Check whether another package manager or unattended update is running. Wait for it to complete; do not delete lock files while a process is active.'],
    ['disk', /no space left on device|not enough free space|write error.*(?:28|space)/i, 'Insufficient disk space', 'Use df -h and df -i to inspect free space and inodes. Review what is consuming storage before removing anything.'],
    ['duplicates', /configured multiple times|conflicting values set for option signed-by/i, 'Duplicate or conflicting repository entries', 'Inspect both /etc/apt/sources.list and /etc/apt/sources.list.d/. Keep intentional third-party repositories separate and compare overlapping entries before changing them.'],
    ['dpkg', /dpkg was interrupted|unmet dependencies|held broken packages/i, 'Package state or dependency problem', 'Inspect dpkg --audit and apt-cache policy. Review the proposed package changes before attempting repair.'],
    ['package', /unable to locate package|has no installation candidate/i, 'Package not found', 'Check spelling, architecture, enabled components and whether apt update completed successfully. Use apt-cache search and apt-cache policy for the package.'],
    ['transport', /connection timed out|could not connect|connection refused|network is unreachable|tls handshake|certificate verification failed/i, 'Connection or TLS issue', 'Check network access, system time, proxy settings and the failing mirror. Do not disable TLS verification.'],
    ['format', /malformed (?:entry|stanza)|type .* is not known|the list of sources could not be read/i, 'Repository file syntax issue', 'Inspect the reported file and line. A .sources file uses deb822 field names; a .list file uses one-line entries. Do not mix the syntax.']
  ];
  function diagnose(input, format) {
    const log = typeof input === 'string' ? input.slice(0, 20000).trim() : '';
    const formatHint = format === 'deb822' ? 'Inspect /etc/apt/sources.list.d/kali.sources (deb822 format).' : format === 'legacy' ? 'Inspect /etc/apt/sources.list (legacy one-line format) and check for overlapping entries under /etc/apt/sources.list.d/.' : 'Kali 2026.2 and newer clean installations use kali.sources by default; older installations may still use sources.list. Inspect both locations before changing anything.';
    if (!log) return {status:'empty', matches:[], formatHint};
    const matches = rules.filter(r => r[1].test(log)).map(r => ({id:r[0], title:r[2], advice:r[3]}));
    return {status:matches.length ? 'matched' : 'unknown', matches, formatHint};
  }
  return {diagnose};
});
