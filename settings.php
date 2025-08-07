<?php
add_action('admin_menu', 'cccap_add_settings_menu');

function cccap_add_settings_menu() {
    add_menu_page(
        'Currency Converter Settings',
        'Currency Converter',
        'manage_options',
        'cccap-settings',
        'cccap_settings_page_html',
        'dashicons-chart-line',
        100
    );
}

add_action('admin_init', 'cccap_settings_init');

function cccap_settings_init() {
    register_setting('cccap_settings_group', 'cccap_api_key');
    register_setting('cccap_settings_group', 'cccap_from_currency_list');

    add_settings_section('cccap_settings_section', 'Currency Converter Settings', null, 'cccap-settings');

    add_settings_field('cccap_api_key', 'ExchangeRate API Key', 'cccap_api_key_render', 'cccap-settings', 'cccap_settings_section');
    add_settings_field('cccap_from_currency_list', 'Available Currencies (comma-separated)', 'cccap_from_currency_render', 'cccap-settings', 'cccap_settings_section');
}

function cccap_api_key_render() {
    echo "<input type='text' name='cccap_api_key' value='" . esc_attr(get_option('cccap_api_key')) . "' size='50'>";
}

function cccap_from_currency_render() {
    echo "<input type='text' name='cccap_from_currency_list' value='" . esc_attr(get_option('cccap_from_currency_list')) . "' size='50'>";
    echo "<p class='description'>Example: USD,EUR,GBP,AED</p>";
}

function cccap_settings_page_html() {
    ?>
<div class="wrap">
    <h1>Currency Converter Settings</h1>
    <form method="post" action="options.php">
        <?php
            settings_fields('cccap_settings_group');
            do_settings_sections('cccap-settings');
            submit_button();
            ?>
    </form>
</div>
<?php
}
