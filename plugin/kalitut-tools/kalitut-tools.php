<?php
/**
 * Plugin Name: KaliTut Tools
 * Description: Lightweight, local-only interactive troubleshooting resources for KaliTut.
 * Version: 0.2.0
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Author: KaliTut
 * Requires PHP: 8.0
 */
if (!defined('ABSPATH')) { exit; }
add_shortcode('kalitut_apt_diagnostic', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-apt-core', $base . 'assets/apt-core.js', [], '0.1.3', true);
    wp_enqueue_script('kalitut-apt-ui', $base . 'assets/apt-ui.js', ['kalitut-apt-core'], '0.1.3', true);
    $id = wp_unique_id('kt-apt-');
    ob_start(); ?>
    <section class="kt-apt" data-kt-apt aria-label="APT error diagnostic">
      <p><strong>APT error diagnostic</strong> — identify likely causes of update errors without sending your text to a server.</p>
      <label for="<?php echo esc_attr($id); ?>-log">Paste the error text (remove passwords, tokens and private URLs first)</label>
      <textarea id="<?php echo esc_attr($id); ?>-log" maxlength="20000" rows="7" data-log placeholder="Example: Temporary failure resolving 'http.kali.org'"></textarea>
      <label for="<?php echo esc_attr($id); ?>-format">Repository format</label>
      <select id="<?php echo esc_attr($id); ?>-format" data-format><option value="unknown">Not sure</option><option value="deb822">kali.sources (deb822)</option><option value="legacy">sources.list (legacy)</option></select>
      <div class="kt-actions"><button type="button" data-analyze>Diagnose error</button><button type="button" data-clear>Clear</button></div>
      <div data-results role="status" aria-live="polite"></div>
      <noscript>Enable JavaScript to use the diagnostic. The troubleshooting guides below remain available.</noscript>
    </section>
    <?php return ob_get_clean();
});
add_shortcode('kalitut_cidr_calculator', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-cidr-core', $base . 'assets/cidr-core.js', [], '0.1.3', true);
    wp_enqueue_script('kalitut-cidr-ui', $base . 'assets/cidr-ui.js', ['kalitut-cidr-core'], '0.1.3', true);
    $id = wp_unique_id('kt-cidr-');
    ob_start(); ?>
    <section class="kt-apt kt-cidr" data-kt-cidr aria-label="IPv4 subnet calculator">
      <form><label for="<?php echo esc_attr($id); ?>">IPv4 address and CIDR prefix</label>
      <input id="<?php echo esc_attr($id); ?>" data-cidr-input type="text" maxlength="18" autocomplete="off" spellcheck="false" placeholder="192.168.1.42/24" required>
      <div class="kt-actions"><button type="submit">Calculate subnet</button><button type="button" data-clear>Clear</button></div></form>
      <div data-results role="status" aria-live="polite"></div>
      <noscript>Enable JavaScript to calculate a subnet.</noscript>
    </section>
    <?php return ob_get_clean();
});
add_shortcode('kalitut_pi_pinout', function () {
    $pins = json_decode(file_get_contents(__DIR__ . '/assets/pinout.json'), true);
    if (!is_array($pins) || count($pins) !== 40) return '<p>Pinout currently unavailable.</p>';
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-pinout', $base . 'assets/pinout-ui.js', [], '0.1.3', true);
    $id = wp_unique_id('kt-pi-');
    ob_start(); ?>
    <section class="kt-apt kt-pinout" data-kt-pinout aria-label="Raspberry Pi GPIO pinout explorer">
      <p><strong>Safety:</strong> Disconnect power before wiring. GPIO signals use 3.3 V logic and are not 5 V tolerant. Locate physical pin 1 on your actual board before connecting anything.</p>
      <label for="<?php echo esc_attr($id); ?>-model">Board model (40-pin header only)</label>
      <select id="<?php echo esc_attr($id); ?>-model" data-model><option value="5">Pi 5</option><option value="4">Pi 4 Model B</option><option value="3">Pi 3 Model B / B+</option><option value="2">Pi 2 Model B</option><option value="zero">Pi Zero / Zero W / Zero 2 W</option></select>
      <p data-model-note>Pi 5 uses the dedicated debug header for its primary UART by default.</p>
      <label for="<?php echo esc_attr($id); ?>-filter">Highlight pins</label>
      <select id="<?php echo esc_attr($id); ?>-filter" data-filter><option value="all">All pins</option><option value="power">Power</option><option value="ground">Ground</option><option value="gpio">GPIO</option><option value="reserved">Reserved HAT ID</option><option value="I2C">I2C</option><option value="SPI">SPI</option><option value="UART">UART</option><option value="PWM">PWM</option><option value="PCM">PCM</option></select>
      <p>Header schematic: odd pins on the left, even pins on the right. This is not a physical board orientation guide.</p>
      <div class="kt-pin-grid">
      <?php foreach ($pins as $pin) { ?>
        <button type="button" class="kt-pin" data-pin="<?php echo esc_attr($pin['pin']); ?>" data-category="<?php echo esc_attr($pin['category']); ?>" data-function="<?php echo esc_attr($pin['function']); ?>" data-name="<?php echo esc_attr($pin['name']); ?>" aria-pressed="false"><strong><?php echo esc_html($pin['pin']); ?> · <?php echo esc_html($pin['name']); ?></strong><span><?php echo esc_html($pin['function']); ?></span></button>
      <?php } ?>
      </div>
      <div data-pin-detail role="status" aria-live="polite">Select a pin to see its details.</div>
      <noscript>The pin labels above remain available; interactive highlighting requires JavaScript.</noscript>
    </section>
    <?php return ob_get_clean();
});
add_shortcode('kalitut_wifi_directory', function () {
    $path = __DIR__ . '/assets/wifi.json';
    $data = is_readable($path) ? json_decode(file_get_contents($path), true) : null;
    if (!is_array($data) || !isset($data['records']) || !is_array($data['records'])) return '<p>Wi-Fi reference currently unavailable.</p>';
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-wifi', $base . 'assets/wifi-ui.js', [], '0.1.3', true);
    $id = wp_unique_id('kt-wifi-');
    ob_start(); ?>
    <section class="kt-apt kt-wifi" data-kt-wifi aria-label="Linux Wi-Fi adapter reference">
      <p>Dataset <?php echo esc_html($data['dataset_version']); ?> · Sources reviewed <?php echo esc_html($data['reviewed']); ?>. Documentation only; no KaliTut hardware tests yet. USB IDs can be shared by different models. Verify the actual revision and installed driver.</p>
      <label for="<?php echo esc_attr($id); ?>-search">Search model, chipset, USB ID or driver</label>
      <input id="<?php echo esc_attr($id); ?>-search" type="search" data-search maxlength="100" placeholder="e.g. MT7612U or 0e8d:7612" autocomplete="off">
      <label for="<?php echo esc_attr($id); ?>-band">Frequency band</label>
      <select id="<?php echo esc_attr($id); ?>-band" data-band><option value="all">All bands</option><option value="2.4">2.4 GHz only</option><option value="dual">2.4 / 5 GHz</option></select>
      <div class="kt-actions"><button type="button" data-reset>Clear filters</button></div>
      <p data-count role="status" aria-live="polite"><?php echo esc_html(count($data['records'])); ?> records</p>
      <div class="kt-wifi-grid">
      <?php foreach ($data['records'] as $r) { ?>
        <article class="kt-wifi-record" data-record data-band="<?php echo esc_attr($r['band']); ?>" data-search-text="<?php echo esc_attr(implode(' ', [$r['brand'],$r['model'],$r['chipset'],$r['usb_id'],$r['driver'],$r['revision'] ?? ''])); ?>">
          <h3><?php echo esc_html($r['brand'].' '.$r['model']); ?></h3>
          <dl><dt>Chipset</dt><dd><?php echo esc_html($r['chipset']); ?></dd><dt>USB ID</dt><dd><code><?php echo esc_html($r['usb_id']); ?></code></dd><dt>Band</dt><dd><?php echo esc_html($r['band']==='dual'?'2.4 / 5 GHz':'2.4 GHz'); ?></dd><dt>Driver family</dt><dd><?php echo esc_html($r['driver']); ?></dd><dt>Revision</dt><dd><?php echo esc_html($r['revision'] ?? 'Not established'); ?></dd><dt>Evidence</dt><dd>Documentation only</dd><dt>Lab test</dt><dd>Not tested</dd></dl>
          <p><?php echo esc_html($r['notes']); ?></p>
          <details><summary>Evidence sources</summary><ul><?php foreach($r['sources'] as $i=>$source) { ?><li><a rel="nofollow" href="<?php echo esc_url($source['url']); ?>"><?php echo esc_html(ucfirst($source['type']).' source '.($i+1)); ?></a></li><?php } ?></ul></details>
        </article>
      <?php } ?>
      </div>
      <noscript>All records are shown. Search and filters require JavaScript.</noscript>
    </section>
    <?php return ob_get_clean();
});

add_action('wp_enqueue_scripts', function () { if (is_page(8431)) wp_enqueue_style('kalitut-tools', plugin_dir_url(__FILE__) . 'assets/tools.css', [], '0.1.7'); });

add_shortcode('kalitut_chmod_calculator', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-chmod-core', $base . 'assets/chmod-core.js', [], '1.0.0', true);
    wp_enqueue_script('kalitut-chmod-ui', $base . 'assets/chmod-ui.js', ['kalitut-chmod-core'], '1.0.0', true);
    ob_start(); ?>
    <section class="kt-apt kt-chmod" data-kt-chmod aria-label="Linux file permission calculator">
      <label>Octal permissions <input data-octal value="755" maxlength="4" inputmode="numeric"></label>
      <label>Symbolic permissions <input data-symbolic value="rwxr-xr-x" maxlength="9" spellcheck="false"></label>
      <table><thead><tr><th>Permission</th><th>Owner</th><th>Group</th><th>Others</th></tr></thead><tbody>
      <?php foreach (['Read'=>4,'Write'=>2,'Execute'=>1,'Special'=>0] as $label=>$bit) { ?>
      <tr><th scope="row"><?php echo esc_html($label); ?></th>
      <?php foreach (['Owner','Group','Others'] as $i=>$who) { $value = $bit ? $bit << (6-3*$i) : 512 << (2-$i); $name = $bit ? $who.' '.$label : ['SUID','SGID','Sticky bit'][$i]; ?>
      <td><input type="checkbox" data-bit="<?php echo esc_attr($value); ?>" aria-label="<?php echo esc_attr($name); ?>"></td>
      <?php } ?></tr><?php } ?>
      </tbody></table>
      <p>Special bits: SUID / SGID / Sticky bit.</p>
      <div class="kt-actions"><?php foreach (['644','755','600','700','664','777','1777'] as $mode) { ?><button type="button" data-preset="<?php echo esc_attr($mode); ?>"><?php echo esc_html($mode); ?></button><?php } ?></div>
      <label>File or directory <input data-file value="example.sh" maxlength="512"></label>
      <p><code data-command style="overflow-wrap:anywhere"></code></p>
      <div class="kt-actions"><button type="button" data-copy>Copy command</button><button type="button" data-preset="755">Reset permissions</button></div>
      <p data-warning role="status"></p><p data-error role="status"></p>
      <noscript>Enable JavaScript to calculate permissions.</noscript>
    </section>
    <?php return ob_get_clean();
});

add_shortcode('kalitut_crontab_generator', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-cron-core', $base . 'assets/cron-core.js', [], '1.0.0', true);
    wp_enqueue_script('kalitut-cron-ui', $base . 'assets/cron-ui.js', ['kalitut-cron-core'], '1.0.0', true);
    ob_start(); ?>
    <section class="kt-apt kt-cron" data-kt-cron aria-label="Crontab generator">
    <div class="kt-actions"><?php foreach (['Every minute'=>'* * * * *','Every 15 minutes'=>'*/15 * * * *','Hourly'=>'0 * * * *','Daily midnight'=>'0 0 * * *','Weekdays 9 AM'=>'0 9 * * 1-5','Weekly Sunday'=>'0 0 * * 0','Monthly'=>'0 0 1 * *'] as $label=>$expr) { ?><button type="button" data-cron-preset="<?php echo esc_attr($expr); ?>"><?php echo esc_html($label); ?></button><?php } ?></div>
    <?php foreach (['Minute (0–59)'=>'0','Hour (0–23)'=>'0','Day of month (1–31)'=>'*','Month (1–12)'=>'*','Day of week (0–7)'=>'*'] as $label=>$value) { ?><label><?php echo esc_html($label); ?><input data-field value="<?php echo esc_attr($value); ?>" maxlength="100" spellcheck="false" autocomplete="off"></label><?php } ?>
    <label>Command <input data-task placeholder="/usr/bin/example" maxlength="2000" spellcheck="false"></label>
    <p>Schedule: <code data-expression></code></p><p data-explain role="status"></p>
    <p><code data-result style="overflow-wrap:anywhere"></code></p>
    <div class="kt-actions"><button type="button" data-copy>Copy crontab entry</button></div>
    <p data-note role="status"></p><p>In common Linux cron implementations, when both day fields are restricted, either matching day can trigger the job. Times use the cron daemon's configured timezone.</p>
    <noscript>Enable JavaScript to generate an entry.</noscript></section>
    <?php return ob_get_clean();
});

add_shortcode('kalitut_ssh_diagnostic', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-ssh-core', $base . 'assets/ssh-core.js', [], '1.0.0', true);
    wp_enqueue_script('kalitut-ssh-ui', $base . 'assets/ssh-ui.js', ['kalitut-ssh-core'], '1.0.0', true);
    ob_start(); ?>
    <section class="kt-apt kt-ssh" data-kt-ssh aria-label="SSH connection diagnostic">
      <p>Paste an SSH error to identify likely causes. Remove credentials, private keys, private addresses and confidential details first.</p>
      <label>SSH error message<textarea data-log rows="5" maxlength="20000" placeholder="ssh: connect to host example.com port 22: Connection refused"></textarea></label>
      <div class="kt-actions"><button type="button" data-analyze>Diagnose connection</button><button type="button" data-clear>Clear</button></div>
      <div data-results role="status" aria-live="polite"></div>
      <noscript>Enable JavaScript to diagnose an error.</noscript>
    </section>
    <?php return ob_get_clean();
});

add_shortcode('kalitut_pi_boot_diagnostic', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-piboot-core', $base . 'assets/piboot-core.js', [], '1.0.0', true);
    wp_enqueue_script('kalitut-piboot-ui', $base . 'assets/piboot-ui.js', ['kalitut-piboot-core'], '1.0.0', true);
    ob_start(); ?>
    <section class="kt-apt kt-piboot" data-kt-piboot aria-label="Raspberry Pi boot diagnostic">
      <label>Board model<select data-model><option value="5">Pi 5</option><option value="4">Pi 4</option><option value="3">Pi 3</option><option value="zero">Pi Zero series</option><option value="other">Other / unsure</option></select></label>
      <label>Boot medium<select data-medium><option value="sd">microSD</option><option value="usb">USB drive</option><option value="nvme">NVMe</option><option value="other">Other / unsure</option></select></label>
      <label>Primary symptom<select data-symptom><option value="power">No power or unstable power</option><option value="media">Boot media not recognized</option><option value="display">Blank display</option><option value="loop">Repeated reboot</option><option value="network">Cannot reach Pi over network</option><option value="led">Unusual LED pattern</option></select></label>
      <div class="kt-actions"><button type="button" data-analyze>Diagnose boot problem</button></div>
      <div data-results role="status" aria-live="polite"></div><noscript>Enable JavaScript to generate troubleshooting guidance.</noscript>
    </section>
    <?php return ob_get_clean();
});

add_shortcode('kalitut_subnetting_trainer', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-subpractice-core', $base . 'assets/subpractice-core.js', [], '1.0.0', true);
    wp_enqueue_script('kalitut-subpractice-ui', $base . 'assets/subpractice-ui.js', ['kalitut-subpractice-core'], '1.0.0', true);
    ob_start(); ?>
    <section class="kt-apt kt-subpractice" data-kt-subpractice aria-label="Subnetting practice trainer">
      <label>Difficulty<select data-level><option value="beginner">Beginner</option><option value="intermediate">Intermediate</option><option value="advanced">Advanced</option></select></label>
      <p data-score role="status"></p><p><strong data-question></strong></p>
      <form><label>Your answer<input data-answer required maxlength="32" autocomplete="off" spellcheck="false"></label><div class="kt-actions"><button type="submit" data-check>Check answer</button><button type="button" data-next>Next question</button><button type="button" data-reset>Reset score</button></div></form>
      <p data-feedback role="status" aria-live="polite"></p><noscript>Enable JavaScript to practice subnetting.</noscript>
    </section>
    <?php return ob_get_clean();
});

add_shortcode('kalitut_nginx_generator', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-nginx-core', $base . 'assets/nginx-core.js', [], '1.0.1', true);
    wp_enqueue_script('kalitut-nginx-ui', $base . 'assets/nginx-ui.js', ['kalitut-nginx-core'], '1.0.0', true);
    ob_start(); ?>
    <section class="kt-apt kt-nginx" data-kt-nginx aria-label="NGINX configuration generator">
      <label>Configuration type<select data-option="mode"><option value="static">Static website</option><option value="proxy">Reverse proxy</option><option value="php">PHP-FPM</option></select></label>
      <label>Hostname<input data-option="host" value="example.com"></label>
      <div data-mode="static php"><label>Document root<input data-option="root" value="/var/www/example/public"></label></div>
      <div data-mode="proxy"><label>Upstream origin<input data-option="upstream" value="http://127.0.0.1:3000"></label><label><input type="checkbox" data-option="ws"> WebSocket support</label></div>
      <div data-mode="php"><label>PHP-FPM socket<input data-option="socket" value="/run/php/php8.4-fpm.sock"></label></div>
      <label><input type="checkbox" data-option="tls"> HTTPS with existing certificates</label>
      <div data-tls-fields hidden><label>Certificate path<input data-option="cert" value="/etc/letsencrypt/live/example.com/fullchain.pem"></label><label>Private key path<input data-option="key" value="/etc/letsencrypt/live/example.com/privkey.pem"></label></div>
      <p data-status role="status"></p><pre style="overflow:auto"><code data-output></code></pre><div class="kt-actions"><button type="button" data-copy>Copy configuration</button></div>
      <p>Check paths, installed modules and upstream trust settings. Run nginx -t before reloading. HTTPS requires existing valid certificates; HTTP redirection is not generated.</p><noscript>Enable JavaScript to generate configuration.</noscript>
    </section>
    <?php return ob_get_clean();
});

add_shortcode('kalitut_compose_generator', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-compose-core', $base . 'assets/compose-core.js', [], '1.0.0', true);
    wp_enqueue_script('kalitut-compose-ui', $base . 'assets/compose-ui.js', ['kalitut-compose-core'], '1.0.0', true);
    ob_start(); ?>
    <section class="kt-apt kt-compose" data-kt-compose aria-label="Docker Compose generator">
    <p>Up to 12 services. Enter one mapping or variable per line. Do not enter secrets.</p>
    <div data-services></div><template><fieldset data-service><legend>Service</legend>
    <label>Name<input data-key="name"></label><label>Image<input data-key="image" value="nginx:alpine"></label>
    <label>Restart policy<select data-key="restart"><option>unless-stopped</option><option>no</option><option>always</option><option>on-failure</option></select></label>
    <label>Ports<textarea data-key="ports" rows="2" placeholder="127.0.0.1:8080:80"></textarea></label>
    <label>Volumes<textarea data-key="volumes" rows="2" placeholder="data:/data"></textarea></label>
    <label>Environment<textarea data-key="env" rows="2" placeholder="TZ=UTC"></textarea></label>
    <label>Dependencies (service names)<textarea data-key="depends" rows="2"></textarea></label>
    <button type="button" data-remove>Remove service</button></fieldset></template>
    <div class="kt-actions"><button type="button" data-add>Add service</button></div><p data-status role="status"></p>
    <pre style="overflow:auto"><code data-output></code></pre><div class="kt-actions"><button type="button" data-copy>Copy YAML</button><button type="button" data-download>Download compose.yaml</button></div>
    <p>Validate with docker compose config before deployment. Ports without a host IP may be exposed on all interfaces. Dependencies do not guarantee readiness.</p><noscript>Enable JavaScript to generate YAML.</noscript>
    </section>
    <?php return ob_get_clean();
});

add_shortcode('kalitut_wireshark_builder', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-wireshark-core', $base . 'assets/wireshark-core.js', [], '1.0.0', true);
    wp_enqueue_script('kalitut-wireshark-ui', $base . 'assets/wireshark-ui.js', ['kalitut-wireshark-core'], '1.0.0', true);
    ob_start(); ?>
    <section class="kt-apt kt-ws" data-kt-ws aria-label="Wireshark filter builder">
    <label>Filter type<select data-option="mode"><option value="display">Display filter</option><option value="capture">Capture filter (BPF)</option></select></label>
    <label>Protocol<select data-option="protocol"><?php foreach (['any','tcp','udp','icmp','dns','http','tls'] as $v) { ?><option value="<?php echo esc_attr($v); ?>"><?php echo esc_html(strtoupper($v)); ?></option><?php } ?></select></label>
    <label>IPv4 address (optional)<input data-option="ip" placeholder="192.168.1.10"></label>
    <label>Port (optional)<input data-option="port" inputmode="numeric" placeholder="443"></label>
    <label>Address and port direction<select data-option="direction"><option value="any">Either</option><option value="src">Source</option><option value="dst">Destination</option></select></label>
    <label>TCP flag<select data-option="flag"><?php foreach (['any','syn','ack','fin','rst'] as $v) { ?><option value="<?php echo esc_attr($v); ?>"><?php echo esc_html(strtoupper($v)); ?></option><?php } ?></select></label>
    <p data-status role="status"></p><pre style="overflow:auto"><code data-output></code></pre><div class="kt-actions"><button type="button" data-copy>Copy filter</button></div>
    <p>Use filters only on traffic you are authorized to inspect. Capture filters discard nonmatching packets; display filters do not.</p><noscript>Enable JavaScript to build filters.</noscript>
    </section>
    <?php return ob_get_clean();
});

add_shortcode('kalitut_ufw_generator', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-ufw-core', $base . 'assets/ufw-core.js', [], '1.0.0', true);
    wp_enqueue_script('kalitut-ufw-ui', $base . 'assets/ufw-ui.js', ['kalitut-ufw-core'], '1.0.0', true);
    ob_start(); ?>
    <section class="kt-apt kt-ufw" data-kt-ufw aria-label="UFW firewall rule generator">
    <label>Action<select data-option="action"><option>allow</option><option>deny</option><option>reject</option></select></label>
    <label>Direction<select data-option="direction"><option value="in">Incoming</option><option value="out">Outgoing</option></select></label>
    <label>Protocol<select data-option="protocol"><option>tcp</option><option>udp</option><option>any</option></select></label>
    <label>Source<input data-option="source" value="any"></label><label>Destination<input data-option="destination" value="any"></label>
    <label>Destination port or range (optional)<input data-option="port" placeholder="443 or 8000:8010"></label>
    <label>Interface (optional)<input data-option="iface" placeholder="eth0"></label>
    <p data-status role="status"></p><pre style="overflow:auto"><code data-output></code></pre><div class="kt-actions"><button type="button" data-copy>Copy command</button></div>
    <p>Warning: firewall rules can interrupt SSH and other services. Check sudo ufw status numbered and preserve a trusted administrative access path. This tool never applies rules or enables UFW.</p><noscript>Enable JavaScript to generate commands.</noscript>
    </section>
    <?php return ob_get_clean();
});

add_shortcode('kalitut_command_explorer', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-commands-core', $base . 'assets/commands-core.js', [], '1.0.0', true);
    wp_enqueue_script('kalitut-commands-ui', $base . 'assets/commands-ui.js', ['kalitut-commands-core'], '1.0.0', true);
    ob_start(); ?>
    <section class="kt-apt kt-commands" data-kt-commands aria-label="Linux command explorer">
    <label>Search commands<input data-search type="search" placeholder="Search command or purpose"></label>
    <label>Category<select data-category><option value="">All categories</option></select></label>
    <label>Difficulty<select data-level><option value="">All levels</option><option>Beginner</option><option>Intermediate</option></select></label>
    <p data-count role="status"></p><div data-results></div><noscript>Enable JavaScript to search commands.</noscript>
    </section>
    <?php return ob_get_clean();
});

add_shortcode('kalitut_systemd_generator', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-systemd-core', $base . 'assets/systemd-core.js', [], '1.0.0', true);
    wp_enqueue_script('kalitut-systemd-ui', $base . 'assets/systemd-ui.js', ['kalitut-systemd-core'], '1.0.0', true);
    ob_start(); ?>
    <section class="kt-apt kt-systemd" data-kt-systemd aria-label="Systemd service generator">
    <label>Service name (without suffix)<input data-option="name" value="myapp"></label>
    <label>Description<input data-option="description" value="My application"></label>
    <label>Executable path<input data-option="exec" value="/usr/local/bin/myapp"></label>
    <label>Simple arguments<input data-option="args" placeholder="--port 8080"></label>
    <label>Working directory<input data-option="cwd" value="/opt/myapp"></label>
    <label>Existing non-root user<input data-option="user" value="myapp"></label>
    <label>Group (optional)<input data-option="group"></label>
    <label>Restart policy<select data-option="restart"><option>on-failure</option><option>no</option><option>always</option></select></label>
    <label>Startup ordering (After)<input data-option="after" value="network.target"></label>
    <label>Environment variables (one KEY=value per line)<textarea data-option="env" rows="3" placeholder="APP_ENV=production"></textarea></label>
    <label><input type="checkbox" data-option="harden" checked> Basic security hardening</label>
    <p data-status role="status"></p><pre style="overflow:auto"><code data-output></code></pre><div class="kt-actions"><button type="button" data-copy>Copy unit</button><button type="button" data-download>Download service file</button></div>
    <p>Do not enter secrets. Verify executable paths, account permissions and sandbox compatibility. Use systemd-analyze verify before installation.</p><noscript>Enable JavaScript to generate a unit.</noscript>
    </section>
    <?php return ob_get_clean();
});

add_shortcode('kalitut_hardening_checklist', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-hardening-core', $base . 'assets/hardening-core.js', [], '1.0.0', true);
    wp_enqueue_script('kalitut-hardening-ui', $base . 'assets/hardening-ui.js', ['kalitut-hardening-core'], '1.0.0', true);
    ob_start(); ?>
    <section class="kt-apt kt-hardening" data-kt-hardening aria-label="Linux security hardening checklist">
    <p>Self-assessment only. Mark checks after reviewing your own system. Commands are inspection examples, not automated scans.</p>
    <label>Assessment progress<progress max="27" value="0"></progress></label><p data-summary role="status"></p>
    <div data-items></div><div class="kt-actions"><button type="button" data-export>Export assessment</button><button type="button" data-reset>Reset assessment</button></div>
    <p>Results remain in this page session. Export before leaving. Never change remote access or firewall settings without a recovery path.</p><noscript>Enable JavaScript to use the checklist.</noscript>
    </section>
    <?php return ob_get_clean();
});

add_shortcode('kalitut_disk_analyzer', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-disk-core', $base . 'assets/disk-core.js', [], '1.0.0', true);
    wp_enqueue_script('kalitut-disk-ui', $base . 'assets/disk-ui.js', ['kalitut-disk-core'], '1.0.0', true);
    ob_start(); ?>
    <section class="kt-apt kt-disk" data-kt-disk aria-label="Linux disk usage analyzer">
    <label>Command output format<select data-mode><option value="df">df -hP</option><option value="du">du -h --max-depth=1 .</option><option value="lsblk">lsblk -o NAME,SIZE,TYPE,MOUNTPOINT</option></select></label>
    <label>Paste command output<textarea data-input rows="9" maxlength="200000" placeholder="Paste output here"></textarea></label>
    <div class="kt-actions"><button type="button" data-analyze>Analyze storage</button></div>
    <p data-status role="status"></p><div data-results></div>
    <p>Review large directories before making changes. Never delete system files, logs or application data solely because of size. Directory totals and block device sizes can overlap; bars are relative to the largest row, not additive.</p><noscript>Enable JavaScript to analyze output.</noscript>
    </section>
    <?php return ob_get_clean();
});

add_shortcode('kalitut_kali_usb_assistant', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-kaliboot-core', $base . 'assets/kaliboot-core.js', [], '1.0.0', true);
    wp_enqueue_script('kalitut-kaliboot-ui', $base . 'assets/kaliboot-ui.js', ['kalitut-kaliboot-core'], '1.0.0', true);
    ob_start(); ?>
    <section class="kt-apt kt-kaliboot" data-kt-kaliboot aria-label="Kali Linux USB boot assistant">
    <label>Preparation operating system<select data-option="os"><option value="windows">Windows</option><option value="linux">Linux</option><option value="mac">macOS</option></select></label>
    <label>Target firmware<select data-option="firmware"><option value="unknown">Unknown</option><option value="uefi">UEFI</option><option value="legacy">Legacy BIOS</option></select></label>
    <label>Goal<select data-option="goal"><option value="live">Live USB</option><option value="persistent">Persistent Live USB</option><option value="installer">Installer USB</option></select></label>
    <label>Problem<select data-option="symptom"><option value="prepare">Preparing a USB</option><option value="missing">USB missing from boot menu</option><option value="security">Secure Boot error</option><option value="black">Black screen</option><option value="persistence">Persistence not working</option></select></label>
    <ol data-results aria-live="polite"></ol>
    <h3>SHA-256 digest comparison</h3><label>Expected digest<input data-expected maxlength="64"></label><label>Computed digest<input data-actual maxlength="64"></label><div class="kt-actions"><button type="button" data-compare>Compare digests</button></div><p data-hash-result role="status"></p>
    <p>This tool does not write USB drives, calculate file hashes or change firmware settings.</p><noscript>Enable JavaScript to use the assistant.</noscript>
    </section>
    <?php return ob_get_clean();
});

add_shortcode('kalitut_lab_calculator', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-lab-core', $base . 'assets/lab-core.js', [], '1.0.1', true);
    wp_enqueue_script('kalitut-lab-ui', $base . 'assets/lab-ui.js', ['kalitut-lab-core'], '1.0.0', true);
    ob_start(); ?>
    <section class="kt-apt kt-lab" data-kt-lab aria-label="Security lab resource calculator">
    <fieldset data-host><legend>Host resources</legend>
    <label>Total RAM (GiB)<input type="number" data-key="ram" value="32" min="1"></label>
    <label>Logical CPUs<input type="number" data-key="cpu" value="12" min="1"></label>
    <label>Available storage (GiB)<input type="number" data-key="disk" value="500" min="1"></label>
    <label>Host RAM reserve (GiB)<input type="number" data-key="reserve" value="8" min="0"></label>
    <label>Storage reserve (GiB)<input type="number" data-key="diskReserve" value="50" min="0"></label></fieldset>
    <div data-vms></div><h3>Resource estimate</h3><pre data-result role="status" style="white-space:pre-wrap"></pre>
    <p>Editable presets are illustrative, not vendor minimum requirements. Budget separately for hypervisor overhead, snapshots and workload peaks. Use only authorized, isolated lab environments.</p><noscript>Enable JavaScript to calculate resources.</noscript>
    </section>
    <?php return ob_get_clean();
});

add_shortcode('kalitut_umask_calculator', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-umask-core', $base . 'assets/umask-core.js', [], '1.0.0', true);
    wp_enqueue_script('kalitut-umask-ui', $base . 'assets/umask-ui.js', ['kalitut-umask-core'], '1.0.0', true);
    ob_start(); ?>
    <section class="kt-apt kt-umask" data-kt-umask aria-label="umask calculator">
    <label>Octal mask or symbolic allowed permissions<input data-mask value="022"></label>
    <div class="kt-actions"><?php foreach (['022','027','077','002','000'] as $mask) { ?><button type="button" data-preset="<?php echo esc_attr($mask); ?>"><?php echo esc_html($mask); ?></button><?php } ?></div>
    <fieldset><legend>Permissions to mask (remove)</legend><?php foreach (['Owner'=>6,'Group'=>3,'Others'=>0] as $name=>$shift) { ?><div><strong><?php echo esc_html($name); ?></strong><?php foreach (['Read'=>4,'Write'=>2,'Execute'=>1] as $label=>$bit) { ?><label><input type="checkbox" data-bit="<?php echo esc_attr($bit << $shift); ?>"><?php echo esc_html($label); ?></label><?php } ?></div><?php } ?></fieldset>
    <p data-status role="status"></p><pre data-result style="white-space:pre-wrap"></pre>
    <p>Assumes requested modes 0666 for files and 0777 for directories. Applications and default ACLs can produce different results. umask does not change existing files.</p><noscript>Enable JavaScript to calculate permissions.</noscript>
    </section>
    <?php return ob_get_clean();
});

add_shortcode('kalitut_port_reference', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-ports-core', $base . 'assets/ports-core.js', [], '1.0.0', true);
    wp_enqueue_script('kalitut-ports-ui', $base . 'assets/ports-ui.js', ['kalitut-ports-core'], '1.0.0', true);
    ob_start(); ?>
    <section class="kt-apt kt-ports" data-kt-ports aria-label="TCP UDP port reference">
    <label>Search port or service<input type="search" data-search placeholder="443 or HTTPS"></label>
    <label>Category<select data-category><option value="">All categories</option></select></label>
    <label>Transport<select data-protocol><option value="">All protocols</option><option>TCP</option><option>UDP</option></select></label>
    <p data-count role="status"></p><div style="overflow:auto"><table><thead><tr><th scope="col">Port</th><th scope="col">Transport</th><th scope="col">Service</th><th scope="col">Category</th><th scope="col">Security note</th></tr></thead><tbody data-results></tbody></table></div>
    <p>Common conventions only, not a complete IANA registry or a network scanner. Applications may use custom ports.</p><noscript>Enable JavaScript to search the reference.</noscript>
    </section>
    <?php return ob_get_clean();
});

add_shortcode('kalitut_fstab_generator', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-fstab-core', $base . 'assets/fstab-core.js', [], '1.0.0', true);
    wp_enqueue_script('kalitut-fstab-ui', $base . 'assets/fstab-ui.js', ['kalitut-fstab-core'], '1.0.0', true);
    ob_start(); ?>
    <section class="kt-apt kt-fstab" data-kt-fstab aria-label="Linux fstab generator">
    <label>Device identifier<input data-key="source" placeholder="UUID=your-filesystem-uuid"></label>
    <label>Mount point<input data-key="mount" value="/mnt/data"></label>
    <label>Filesystem<select data-key="type"><?php foreach (['ext4','ext3','ext2','xfs','btrfs','vfat','exfat','ntfs3','swap'] as $type) { ?><option><?php echo esc_html($type); ?></option><?php } ?></select></label>
    <label>Mount options<input data-key="options" value="defaults,nofail"></label>
    <p>Supported options: defaults, ro, rw, nofail, noauto, nosuid, nodev, noexec, relatime, noatime.</p>
    <label>Dump<select data-key="dump"><option>0</option><option>1</option></select></label>
    <label>Filesystem check pass<select data-key="pass"><option>0</option><option>1</option><option>2</option></select></label>
    <label>Generated entry<textarea data-output readonly rows="3"></textarea></label><div class="kt-actions"><button type="button" data-copy>Copy entry</button></div><p data-status role="status"></p>
    <p>Back up fstab, verify device identity and mount point, and run findmnt --verify --verbose before rebooting. Do not replace existing root or boot entries blindly.</p><noscript>Enable JavaScript to generate entries.</noscript>
    </section>
    <?php return ob_get_clean();
});

add_shortcode('kalitut_base_converter', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-base-core', $base . 'assets/base-core.js', [], '1.0.0', true);
    wp_enqueue_script('kalitut-base-ui', $base . 'assets/base-ui.js', ['kalitut-base-core'], '1.0.0', true);
    ob_start(); ?>
    <section class="kt-apt kt-base" data-kt-base aria-label="Number base converter">
    <label>Input base<select data-base><option value="2">Binary</option><option value="8">Octal</option><option value="10" selected>Decimal</option><option value="16">Hexadecimal</option></select></label>
    <label>Integer<input data-number value="255" maxlength="1027" autocomplete="off" spellcheck="false"></label>
    <p data-status role="status"></p>
    <?php foreach ([2=>'Binary',8=>'Octal',10=>'Decimal',16=>'Hexadecimal'] as $radix=>$name) { ?>
    <label><?php echo esc_html($name); ?><textarea data-result="<?php echo esc_attr($radix); ?>" readonly rows="2"></textarea></label><div class="kt-actions"><button type="button" data-copy="<?php echo esc_attr($radix); ?>">Copy <?php echo esc_html($name); ?></button></div>
    <?php } ?>
    <p>Supports signed integers up to 1024 input digits. Negative values use a minus sign, not fixed-width two's complement. Fractions are not supported.</p><noscript>Enable JavaScript to convert numbers.</noscript>
    </section>
    <?php return ob_get_clean();
});

add_shortcode('kalitut_checksum_calculator', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.7');
    wp_enqueue_script('kalitut-hash-core', $base . 'assets/hash-core.js', [], '1.0.0', true);
    wp_enqueue_script('kalitut-hash-ui', $base . 'assets/hash-ui.js', ['kalitut-hash-core'], '1.0.0', true);
    ob_start(); ?>
    <section class="kt-apt kt-hash" data-kt-hash aria-label="File checksum calculator">
    <label>Local file (maximum 64 MiB)<input type="file" data-file></label>
    <label>Algorithm<select data-algorithm><option>SHA-256</option><option>SHA-384</option><option>SHA-512</option><option value="SHA-1">SHA-1 (legacy)</option></select></label>
    <div class="kt-actions"><button type="button" data-run>Calculate checksum</button></div>
    <label>Calculated digest<textarea data-output readonly rows="3"></textarea></label>
    <label>Expected hexadecimal digest<textarea data-expected rows="3" maxlength="256"></textarea></label>
    <div class="kt-actions"><button type="button" data-compare>Compare checksums</button><button type="button" data-copy>Copy digest</button></div><p data-status role="status"></p>
    <p>Files are processed locally by this tool. For larger files, including most ISO images, use a local command-line utility. SHA-1 is unsuitable for modern security verification. A matching checksum does not establish publisher authenticity.</p><noscript>Enable JavaScript to calculate checksums.</noscript>
    </section>
    <?php return ob_get_clean();
});
