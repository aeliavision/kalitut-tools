<?php
/**
 * Plugin Name: KaliTut Tools
 * Description: Lightweight, local-only interactive troubleshooting resources for KaliTut.
 * Version: 0.1.6
 * Author: KaliTut
 * Requires PHP: 8.0
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */
if (!defined('ABSPATH')) { exit; }
add_shortcode('kalitut_apt_diagnostic', function () {
    $base = plugin_dir_url(__FILE__);
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.6');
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
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.6');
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
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.6');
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
    wp_enqueue_style('kalitut-tools', $base . 'assets/tools.css', [], '0.1.6');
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

add_action('wp_enqueue_scripts', function () { if (is_page('tools')) wp_enqueue_style('kalitut-tools', plugin_dir_url(__FILE__) . 'assets/tools.css', [], '0.1.6'); });
