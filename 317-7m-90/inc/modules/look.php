<?php
defined('ABSPATH') || exit;

function svnt_look_colors(): array
{
    $saved = (array) get_theme_mod('svnt_look', array());
    $out = array();
    foreach (SVNT_SITE['look'] as $key => [$label, $var, $default]) {
        $out[$key] = array('label' => $label, 'var' => $var, 'default' => $default, 'value' => sanitize_hex_color((string) ($saved[$key] ?? '')) ?: $default);
    }
    return $out;
}

function svnt_look_folder(): array
{
    $up = wp_upload_dir(null, false);
    return array($up['basedir'] . '/' . SVNT_STORE, $up['baseurl'] . '/' . SVNT_STORE);
}

function svnt_look_url(): string
{
    $vars = array();
    foreach (svnt_look_colors() as $c) {
        if ($c['value'] !== $c['default']) {
            $vars[] = $c['var'] . ': ' . $c['value'] . ';';
        }
    }
    if (!$vars) {
        return '';
    }
    $css = ":root:not([data-theme='dark']) {\n    " . implode("\n    ", $vars) . "\n}\n";
    $name = 'look-' . substr(md5($css), 0, 10) . '.css';
    [$dir, $url] = svnt_look_folder();
    if (!is_file("$dir/$name") && (!wp_mkdir_p($dir) || file_put_contents("$dir/$name", $css, LOCK_EX) === false)) {
        return '';
    }
    return "$url/$name";
}

function svnt_look_clear(): void
{
    $dir = svnt_look_folder()[0];
    foreach ((array) glob("$dir/look-*.css") as $file) {
        wp_delete_file($file);
    }
    if (is_dir($dir) && count((array) scandir($dir)) === 2) {
        rmdir($dir);
    }
}

add_action('switch_theme', 'svnt_look_clear');

add_action('wp_enqueue_scripts', function () {
    $url = svnt_look_url();
    if ($url !== '') {
        wp_enqueue_style('svnt-look', $url, array(), null);
    }
}, 200);

if (!is_admin()) {
    return;
}

add_filter('svnt_admin_screens', fn ($screens) => $screens + array(
    'svnt-look' => array('label' => 'Giao diện', 'lead' => 'Logo, biểu tượng website và bộ màu.', 'icon' => 'art', 'order' => 10, 'render' => 'svnt_look_screen'),
));

add_action('admin_enqueue_scripts', function () {
    if (svnt_admin_here() === 'svnt-look') {
        wp_enqueue_media();
        wp_enqueue_script('svnt-admin-look', get_stylesheet_directory_uri() . '/assets/js/admin-look.js', array('svnt-admin'), null, array('in_footer' => true));
    }
}, 20);

svnt_admin_post('svnt_look', 'svnt-look', function (): string {
    $in = wp_unslash($_POST);
    $colors = array();
    foreach (svnt_look_colors() as $key => $c) {
        $value = sanitize_hex_color((string) ($in['color'][$key] ?? ''));
        if ($value && strtolower($value) !== strtolower($c['default'])) {
            $colors[$key] = $value;
        }
    }
    $colors ? set_theme_mod('svnt_look', $colors) : remove_theme_mod('svnt_look');
    $logo = absint($in['logo'] ?? 0);
    $logo ? set_theme_mod('custom_logo', $logo) : remove_theme_mod('custom_logo');
    update_option('site_icon', absint($in['icon'] ?? 0));
    svnt_look_clear();
    return 'Đã lưu giao diện.';
});

function svnt_look_image(string $name, string $label, int $id, string $help): string
{
    $image = $id ? wp_get_attachment_image($id, 'medium') : '';
    return '<tr data-look-image><th scope="row">' . esc_html($label) . '</th><td><input type="hidden" name="' . esc_attr($name) . '" value="' . $id . '"><div data-look-show>' . $image . '</div>'
        . '<div class="svnt-cockpit-actions"><button type="button" class="button" data-look-pick>Chọn ảnh</button><button type="button" class="button" data-look-clear' . ($image === '' ? ' hidden' : '') . '>Dùng ảnh có sẵn</button></div>'
        . '<p class="description">' . esc_html($help) . '</p></td></tr>';
}

function svnt_look_screen(): void
{
    $rows = svnt_look_image('logo', 'Logo', (int) get_theme_mod('custom_logo', 0), 'Để trống thì dùng logo có sẵn của theme.')
        . svnt_look_image('icon', 'Biểu tượng (favicon)', (int) get_option('site_icon', 0), 'Ảnh vuông, từ 512×512 px. Để trống thì dùng biểu tượng có sẵn.');
    foreach (svnt_look_colors() as $key => $c) {
        $rows .= '<tr><th scope="row"><label for="svnt-look-' . esc_attr($key) . '">' . esc_html($c['label']) . '</label></th><td><input type="text" class="svnt-cockpit-picker" id="svnt-look-' . esc_attr($key)
            . '" name="color[' . esc_attr($key) . ']" value="' . esc_attr($c['value']) . '" data-default-color="' . esc_attr($c['default']) . '"></td></tr>';
    }
    svnt_admin_card('Logo và màu', 'Màu áp dụng cho nền sáng; bấm Mặc định để trở về màu gốc.', svnt_admin_form('svnt_look', '<table class="form-table" role="presentation">' . $rows . '</table><button class="button button-primary">Lưu thay đổi</button>'));
}
