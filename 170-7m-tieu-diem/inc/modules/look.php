<?php
defined('ABSPATH') || exit;

function svtd_look_colors(): array
{
    $saved = (array) get_theme_mod('svtd_look', array());
    $out = array();
    foreach (SVTD_SITE['look'] as $key => [$label, $var, $default]) {
        $out[$key] = array('label' => $label, 'var' => $var, 'default' => $default, 'value' => sanitize_hex_color((string) ($saved[$key] ?? '')) ?: $default);
    }
    return $out;
}

function svtd_look_folder(): array
{
    $up = wp_upload_dir(null, false);
    return array($up['basedir'] . '/' . SVTD_STORE, $up['baseurl'] . '/' . SVTD_STORE);
}

function svtd_look_url(): string
{
    $vars = array();
    foreach (svtd_look_colors() as $c) {
        if ($c['value'] !== $c['default']) {
            $vars[] = $c['var'] . ': ' . $c['value'] . ';';
        }
    }
    if (!$vars) {
        return '';
    }
    $css = ":root:not([data-theme='dark']) {\n    " . implode("\n    ", $vars) . "\n}\n";
    $name = 'look-' . substr(md5($css), 0, 10) . '.css';
    [$dir, $url] = svtd_look_folder();
    if (!is_file("$dir/$name") && (!wp_mkdir_p($dir) || file_put_contents("$dir/$name", $css, LOCK_EX) === false)) {
        return '';
    }
    return "$url/$name";
}

function svtd_look_clear(): void
{
    $dir = svtd_look_folder()[0];
    foreach ((array) glob("$dir/look-*.css") as $file) {
        wp_delete_file($file);
    }
    if (is_dir($dir) && count((array) scandir($dir)) === 2) {
        rmdir($dir);
    }
}

add_action('switch_theme', 'svtd_look_clear');

add_action('wp_enqueue_scripts', function () {
    $url = svtd_look_url();
    if ($url !== '') {
        wp_enqueue_style('svtd-look', $url, array(), null);
    }
}, 200);

if (!is_admin()) {
    return;
}

add_filter('svtd_admin_screens', fn ($screens) => $screens + array(
    'svtd-look' => array('label' => 'Giao diện', 'lead' => 'Logo, biểu tượng website và bộ màu.', 'icon' => 'art', 'order' => 10, 'render' => 'svtd_look_screen'),
));

add_action('admin_enqueue_scripts', function () {
    if (svtd_admin_here() === 'svtd-look') {
        wp_enqueue_media();
        wp_enqueue_script('svtd-admin-look', get_stylesheet_directory_uri() . '/assets/js/admin-look.js', array('svtd-admin'), null, array('in_footer' => true));
    }
}, 20);

svtd_admin_post('svtd_look', 'svtd-look', function (): string {
    $in = wp_unslash($_POST);
    $colors = array();
    foreach (svtd_look_colors() as $key => $c) {
        $value = sanitize_hex_color((string) ($in['color'][$key] ?? ''));
        if ($value && strtolower($value) !== strtolower($c['default'])) {
            $colors[$key] = $value;
        }
    }
    $colors ? set_theme_mod('svtd_look', $colors) : remove_theme_mod('svtd_look');
    $logo = absint($in['logo'] ?? 0);
    $logo ? set_theme_mod('custom_logo', $logo) : remove_theme_mod('custom_logo');
    update_option('site_icon', absint($in['icon'] ?? 0));
    svtd_look_clear();
    return 'Đã lưu giao diện.';
});

function svtd_look_image(string $name, string $label, int $id, string $help): string
{
    $image = $id ? wp_get_attachment_image($id, 'medium') : '';
    return '<tr data-look-image><th scope="row">' . esc_html($label) . '</th><td><input type="hidden" name="' . esc_attr($name) . '" value="' . $id . '"><div data-look-show>' . $image . '</div>'
        . '<div class="svtd-workshop-actions"><button type="button" class="button" data-look-pick>Chọn ảnh</button><button type="button" class="button" data-look-clear' . ($image === '' ? ' hidden' : '') . '>Dùng ảnh có sẵn</button></div>'
        . '<p class="description">' . esc_html($help) . '</p></td></tr>';
}

function svtd_look_screen(): void
{
    $rows = svtd_look_image('logo', 'Logo', (int) get_theme_mod('custom_logo', 0), 'Để trống thì dùng logo có sẵn của theme.')
        . svtd_look_image('icon', 'Biểu tượng (favicon)', (int) get_option('site_icon', 0), 'Ảnh vuông, từ 512×512 px. Để trống thì dùng biểu tượng có sẵn.');
    foreach (svtd_look_colors() as $key => $c) {
        $rows .= '<tr><th scope="row"><label for="svtd-look-' . esc_attr($key) . '">' . esc_html($c['label']) . '</label></th><td><input type="text" class="svtd-workshop-picker" id="svtd-look-' . esc_attr($key)
            . '" name="color[' . esc_attr($key) . ']" value="' . esc_attr($c['value']) . '" data-default-color="' . esc_attr($c['default']) . '"></td></tr>';
    }
    svtd_admin_card('Logo và màu', 'Màu áp dụng cho nền sáng; bấm Mặc định để trở về màu gốc.', svtd_admin_form('svtd_look', '<table class="form-table" role="presentation">' . $rows . '</table><button class="button button-primary">Lưu thay đổi</button>'));
}
