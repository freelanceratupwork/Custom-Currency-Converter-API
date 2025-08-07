<?php
/**
 * Plugin Name: Custom Currency Converter API Plugin
 * Description: Two-tab bidirectional converter – Any to CAD and CAD to Any
 * Version: 6.1
 * Author: Muhammad Owais
 */

defined('ABSPATH') || exit;

require_once plugin_dir_path(__FILE__) . 'settings.php';

add_shortcode('currency_converter', 'cccap_render_converter');

function cccap_render_converter() {
    $api_key = esc_attr(get_option('cccap_api_key', 'YOUR_DEFAULT_API_KEY'));
    $from_currencies = explode(',', get_option('cccap_from_currency_list', 'USD,EUR,GBP,AED'));

    ob_start(); ?>

<div class="cccap-container">
    <div class="cccap-tabs">
        <button class="cccap-tab active" onclick="cccap_showTab('to-cad')">CCE Buy</button>
        <button class="cccap-tab" onclick="cccap_showTab('from-cad')">CCE Sell</button>
    </div>

    <!-- TAB 1: Any ➝ CAD -->
    <div class="cccap-tab-content" id="cccap-tab-to-cad">
        <div class="input-main">
            <div class="input-col-1">
                <select id="currency-from-to-cad">
                    <?php foreach ($from_currencies as $cur) { echo "<option value='{$cur}'>{$cur}</option>"; } ?>
                </select>
                <input type="number" id="amount-from-to-cad" placeholder="Amount" />
            </div>
            <div class="input-col-svg">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrows-left-right"
                    width="120" height="120" viewBox="0 0 24 24" stroke-width="2" stroke="#fff" fill="none"
                    stroke-linecap="round" stroke-linejoin="miter">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <line x1="21" y1="17" x2="3" y2="17"></line>
                    <path d="M6 10l-3 -3l3 -3"></path>
                    <line x1="3" y1="7" x2="21" y2="7"></line>
                    <path d="M18 20l3 -3l-3 -3"></path>
                </svg>
            </div>
            <div class="input-col-1">
                <select>
                    <option value="CAD">CAD</option>
                </select>
                <input type="number" id="amount-to-cad" placeholder="Converted Amount (CAD)" />
            </div>
        </div>
        <p id="result-to-cad"></p>
    </div>

    <!-- TAB 2: CAD ➝ Any -->
    <div class="cccap-tab-content" id="cccap-tab-from-cad" style="display:none;">
        <div class="input-main">
            <div class="input-col-1">
                <select>
                    <option value="CAD">CAD</option>
                </select>
                <input type="number" id="amount-from-cad" placeholder="Amount (CAD)" />
            </div>
            <div class="input-col-svg">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrows-left-right"
                    width="120" height="120" viewBox="0 0 24 24" stroke-width="2" stroke="#fff" fill="none"
                    stroke-linecap="round" stroke-linejoin="miter">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                    <line x1="21" y1="17" x2="3" y2="17"></line>
                    <path d="M6 10l-3 -3l3 -3"></path>
                    <line x1="3" y1="7" x2="21" y2="7"></line>
                    <path d="M18 20l3 -3l-3 -3"></path>
                </svg>
            </div>
            <div class="input-col-1">
                <select id="currency-to-from-cad">
                    <?php foreach ($from_currencies as $cur) { echo "<option value='{$cur}'>{$cur}</option>"; } ?>
                </select>
                <input type="number" id="amount-to-from-cad" placeholder="Converted Amount" />
            </div>
        </div>
        <p id="result-from-cad"></p>
    </div>
</div>

<style>
.input-col-1 {
    width: 40%;
}

.input-col-svg {
    width: 10%;
}

.input-main {
    display: flex;
    justify-content: space-between;
    width: 100%;
    flex-direction: row !important;
    align-items: center;
}

.input-col-svg svg {
    width: 50px;
    height: 50px;
}

.cccap-container {
    max-width: 100%;
    margin: auto;
    padding: 20px;
    border-radius: 10px;
    background-color: #2488cc;
    border: 1px solid rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(2px);
    -webkit-backdrop-filter: blur(2px);
    box-shadow: 0 8px 24px rgb(0 0 0 / 28%);
    transition: all 0.3s ease-in-out;
}

.cccap-tabs {
    text-align: center;
    margin-bottom: 30px;
}

button.cccap-tab.active {
    background-color: #2488cc;
    color: #fff;
    border-color: #fff;
}

button.cccap-tab {
    width: 45%;
    background-color: #fff;
    color: #000;
    border: 1px solid #000;
    border-radius: 0px;
    font-size: 16px;
    font-weight: 700;
}

.input-col-1 select {
    flex: 1;
    min-width: 100px;
    font-size: 16px;
    color: #2488cc;
    background-color: rgba(255, 255, 255, 0.8);
    border: 1px solid #2488cc;
    border-radius: 4px;
    -moz-appearance: none;
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 14px;
    transition: all 0.3s ease-in-out;
}

.input-col-1 input {
    margin-top: 10px;
    background-color: transparent;
    border: none;
    border-bottom: 1px solid #fff;
    border-radius: 0px;
    height: 50px;
    color: #000;
    font-size: 16px;
    font-weight: 500;
}

.cccap-tab-content {
    flex-direction: column;
}

#result-to-cad,
#result-from-cad {
    font-size: 20px;
    color: #000;
    text-align: center;
    margin-top: 30px;
}
	
	.input-col-1 input::placeholder {
    color: #fff;

</style>

<script>
const apiKey = '<?php echo $api_key; ?>';

function cccap_showTab(tab) {
    document.querySelectorAll('.cccap-tab').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.cccap-tab-content').forEach(el => el.style.display = 'none');
    document.getElementById(`cccap-tab-${tab}`).style.display = 'flex';
    document.querySelector(`.cccap-tab[onclick*="${tab}"]`).classList.add('active');
}

async function fetchAndConvert(from, to, amount, resultInputId, resultTextId) {
    if (!amount || from === to) return;
    try {
        const res = await fetch(`https://v6.exchangerate-api.com/v6/${apiKey}/pair/${from}/${to}`);
        const data = await res.json();
        if (data.result === 'success') {
            const result = (amount * data.conversion_rate).toFixed(4);
            document.getElementById(resultInputId).value = result;
            document.getElementById(resultTextId).innerText =
                `Rate: ${data.conversion_rate.toFixed(4)} (${from} ➝ ${to})`;
        }
    } catch (e) {
        document.getElementById(resultTextId).innerText = 'Conversion failed.';
    }
}

document.getElementById('amount-from-to-cad').addEventListener('input', () => {
    const amount = parseFloat(document.getElementById('amount-from-to-cad').value);
    const from = document.getElementById('currency-from-to-cad').value;
    fetchAndConvert(from, 'CAD', amount, 'amount-to-cad', 'result-to-cad');
});

document.getElementById('amount-to-cad').addEventListener('input', () => {
    const amount = parseFloat(document.getElementById('amount-to-cad').value);
    const from = document.getElementById('currency-from-to-cad').value;
    fetchAndConvert('CAD', from, amount, 'amount-from-to-cad', 'result-to-cad');
});

document.getElementById('currency-from-to-cad').addEventListener('change', () => {
    const amount = parseFloat(document.getElementById('amount-from-to-cad').value);
    const from = document.getElementById('currency-from-to-cad').value;
    fetchAndConvert(from, 'CAD', amount, 'amount-to-cad', 'result-to-cad');
});

document.getElementById('amount-from-cad').addEventListener('input', () => {
    const amount = parseFloat(document.getElementById('amount-from-cad').value);
    const to = document.getElementById('currency-to-from-cad').value;
    fetchAndConvert('CAD', to, amount, 'amount-to-from-cad', 'result-from-cad');
});

document.getElementById('amount-to-from-cad').addEventListener('input', () => {
    const amount = parseFloat(document.getElementById('amount-to-from-cad').value);
    const to = document.getElementById('currency-to-from-cad').value;
    fetchAndConvert(to, 'CAD', amount, 'amount-from-cad', 'result-from-cad');
});

document.getElementById('currency-to-from-cad').addEventListener('change', () => {
    const amount = parseFloat(document.getElementById('amount-from-cad').value);
    const to = document.getElementById('currency-to-from-cad').value;
    fetchAndConvert('CAD', to, amount, 'amount-to-from-cad', 'result-from-cad');
});

document.addEventListener('DOMContentLoaded', () => cccap_showTab('to-cad'));
</script>

<?php return ob_get_clean(); }
