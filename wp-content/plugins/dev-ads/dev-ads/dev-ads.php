<?php
/*
Plugin Name: Dev Ads Manager PRO
Description: Hiển thị quảng cáo 
Version: 2.1
Author: Duc Tai Dev
*/

// ===== ADMIN MENU =====
add_action('admin_menu', function () {
    add_menu_page(
        'Dev Ads',
        'Dev Ads',
        'manage_options',
        'dev-ads',
        'dev_ads_page',
        'dashicons-megaphone'
    );
});

// ===== PAGE SETTINGS =====
function dev_ads_page() {
    ?>
    <div class="wrap">
        <h1>🔥 Dev Ads Manager</h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('dev_ads_group');
            do_settings_sections('dev-ads');
            submit_button("💾 Lưu quảng cáo");
            ?>
        </form>
    </div>
    <?php
}

// ===== REGISTER SETTINGS =====
add_action('admin_init', function () {

    register_setting('dev_ads_group', 'dev_ads_code');

    add_settings_section('dev_ads_section', '📢 Dán code quảng cáo vào đây', null, 'dev-ads');

    add_settings_field(
        'dev_ads_code',
        'Code quảng cáo',
        function () {
            $value = esc_textarea(get_option('dev_ads_code'));
            echo "<textarea name='dev_ads_code' style='width:100%;height:200px;'>$value</textarea>";
        },
        'dev-ads',
        'dev_ads_section'
    );
});

// ===== STYLE ADS =====
add_action('wp_head', function () {
    ?>
    <style>
    .dev-ads-box {
        position: relative;
        z-index: 9999;
        text-align: center;
        margin: 50px auto;
        padding: 15px;

        border: 1px solid rgba(0,255,204,0.3);
        border-radius: 10px;

        background: rgba(0, 255, 204, 0.03);
        backdrop-filter: blur(5px);

        box-shadow: 0 0 20px rgba(0,255,204,0.15);
    }

    .dev-ads-box iframe,
    .dev-ads-box ins,
    .dev-ads-box a {
        position: relative;
        z-index: 10000;
    }

    .dev-ads-label {
        font-size: 12px;
        color: #00ffcc;
        margin-bottom: 10px;
        opacity: 0.7;
        letter-spacing: 1px;
    }
    </style>
    <?php
});

// ===== FOOTER ADS ONLY =====
add_action('wp_footer', function () {

    $ads = get_option('dev_ads_code');

    if (!empty($ads)) {

        echo "
        <div class='dev-ads-box'>
            <div class='dev-ads-label'>🚀 DEAL HOT</div>
            $ads
        </div>
        ";
    }
});