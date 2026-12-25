<?php
defined('ABSPATH') || exit;

const SVST_ADMIN_PAGE = 'svst-admin';

function svst_admin_screens(): array
{
    $screens = (array) apply_filters('svst_admin_screens', array(
        SVST_ADMIN_PAGE => array('label' => 'Tổng quan', 'lead' => 'Tình trạng của website và lối vào từng phần cài đặt.', 'icon' => 'dashboard', 'order' => 0, 'cap' => 'edit_others_posts', 'render' => 'svst_admin_overview'),
    ));
    $screens = array_map(fn ($s) => $s + array('lead' => '', 'icon' => 'admin-generic', 'order' => 50, 'cap' => 'manage_options'), $screens);
    uasort($screens, fn ($a, $b) => $a['order'] <=> $b['order']);
    return array_filter($screens, fn ($s) => current_user_can($s['cap']));
}

function svst_admin_url(string $page = SVST_ADMIN_PAGE, array $args = array()): string
{
    return add_query_arg(array('page' => $page) + $args, admin_url('admin.php'));
}

function svst_admin_here(): string
{
    $page = isset($_GET['page']) && is_string($_GET['page']) ? sanitize_key($_GET['page']) : '';
    return $page !== '' && isset(svst_admin_screens()[$page]) ? $page : '';
}

add_action('admin_menu', function () {
    add_menu_page(SVST_SITE['brand'], SVST_SITE['brand'], 'edit_others_posts', SVST_ADMIN_PAGE, 'svst_admin_render', 'dashicons-layout', 3);
    foreach (svst_admin_screens() as $slug => $s) {
        add_submenu_page(SVST_ADMIN_PAGE, $s['label'] . ' · ' . SVST_SITE['brand'], $s['label'], $s['cap'], $slug, 'svst_admin_render');
    }
});

add_action('admin_enqueue_scripts', function () {
    if (svst_admin_here() === '') {
        return;
    }
    $assets = get_stylesheet_directory_uri() . '/assets/';
    wp_enqueue_style('svst-admin', $assets . 'css/admin.css', array('wp-color-picker'), null);
    wp_enqueue_script('svst-admin', $assets . 'js/admin.js', array('jquery', 'wp-color-picker'), null, array('in_footer' => true));
});

function svst_admin_render(): void
{
    $screens = svst_admin_screens();
    $here = svst_admin_here();
    if ($here === '') {
        return;
    }
    $s = $screens[$here];
    ?>
    <div class="wrap svst-studio">
        <header class="svst-studio-head">
            <div>
                <p class="svst-studio-brand"><?php echo esc_html(SVST_SITE['brand']); ?> <span>bản <?php echo esc_html(wp_get_theme()->get('Version')); ?></span></p>
                <h1><?php echo esc_html($s['label']); ?></h1>
                <p class="svst-studio-lead"><?php echo esc_html($s['lead']); ?></p>
            </div>
            <a class="button" href="<?php echo esc_url(home_url('/')); ?>" target="_blank" rel="noopener">Xem website</a>
        </header>
        <nav class="svst-studio-nav" aria-label="Các phần cài đặt của theme">
            <?php foreach ($screens as $slug => $x) : ?>
                <a href="<?php echo esc_url(svst_admin_url($slug)); ?>"<?php echo $slug === $here ? ' aria-current="page"' : ''; ?>><span class="dashicons dashicons-<?php echo esc_attr($x['icon']); ?>" aria-hidden="true"></span><?php echo esc_html($x['label']); ?></a>
            <?php endforeach; ?>
        </nav>
        <hr class="wp-header-end">
        <?php
        settings_errors();
        svst_admin_said();
        call_user_func($s['render']);
        ?>
    </div>
    <?php
}

function svst_admin_card(string $title, string $lead, string $body, string $class = ''): void
{
    echo '<section class="svst-studio-card' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><h2>' . esc_html($title) . '</h2>'
        . ($lead !== '' ? '<p class="svst-studio-hint">' . esc_html($lead) . '</p>' : '') . $body . '</section>';
}

function svst_admin_capture(callable $print): string
{
    ob_start();
    $print();
    return (string) ob_get_clean();
}

function svst_admin_checks(array $rows): string
{
    $marks = array('info' => array('info-outline', 'Thông tin'), 'ok' => array('yes-alt', 'Tốt'), 'bad' => array('warning', 'Cần xem'));
    $html = '';
    foreach ($rows as [$ok, $label, $text]) {
        $kind = $ok === null ? 'info' : ($ok ? 'ok' : 'bad');
        [$icon, $word] = $marks[$kind];
        $html .= '<li class="svst-studio-' . $kind . '"><span class="dashicons dashicons-' . $icon . '" aria-hidden="true"></span><b>' . esc_html($label) . '</b><span><span class="screen-reader-text">' . $word . ': </span>' . esc_html($text) . '</span></li>';
    }
    return '<ul class="svst-studio-checks">' . $html . '</ul>';
}

function svst_admin_numbers(array $numbers): string
{
    $html = '';
    foreach ($numbers as $label => [$value, $link]) {
        $html .= '<a href="' . esc_url($link) . '"><b>' . esc_html(is_int($value) ? number_format_i18n($value) : $value) . '</b><span>' . esc_html($label) . '</span></a>';
    }
    return '<div class="svst-studio-numbers">' . $html . '</div>';
}

function svst_admin_switch(string $name, bool $on, string $label, string $help = ''): string
{
    return '<input type="hidden" name="' . esc_attr($name) . '" value="0"><label class="svst-studio-switch"><input type="checkbox" name="' . esc_attr($name) . '" value="1"' . checked($on, true, false) . '>'
        . '<span><b>' . esc_html($label) . '</b>' . ($help !== '' ? '<small>' . esc_html($help) . '</small>' : '') . '</span></label>';
}

function svst_admin_form(string $action, string $body): string
{
    return '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '"><input type="hidden" name="action" value="' . esc_attr($action) . '">'
        . wp_nonce_field($action, '_wpnonce', true, false) . $body . '</form>';
}

function svst_admin_post(string $action, string $page, callable $do, string $cap = 'manage_options'): void
{
    add_action('admin_post_' . $action, function () use ($action, $page, $do, $cap) {
        if (!current_user_can($cap)) {
            wp_die('Bạn không có quyền thực hiện thao tác này.', '', array('response' => 403));
        }
        check_admin_referer($action);
        $said = $do();
        if (is_wp_error($said)) {
            svst_admin_say($said->get_error_message(), 'error');
        } elseif ((string) $said !== '') {
            svst_admin_say((string) $said);
        }
        wp_safe_redirect(svst_admin_url($page));
        exit;
    });
}

function svst_admin_say(string $text, string $kind = 'success'): void
{
    set_transient('svst_admin_said_' . get_current_user_id(), array($kind, $text), 5 * MINUTE_IN_SECONDS);
}

function svst_admin_said(): void
{
    $key = 'svst_admin_said_' . get_current_user_id();
    $said = get_transient($key);
    if (is_array($said)) {
        delete_transient($key);
        wp_admin_notice(esc_html($said[1]), array('type' => $said[0], 'dismissible' => true));
    }
}

function svst_admin_overview(): void
{
    $posts = wp_count_posts('post');
    svst_admin_card('Số liệu', '', svst_admin_numbers((array) apply_filters('svst_admin_numbers', array(
        'Bài đã đăng' => array((int) $posts->publish, admin_url('edit.php?post_status=publish&post_type=post')),
        'Bài hẹn giờ' => array((int) $posts->future, admin_url('edit.php?post_status=future&post_type=post')),
        'Trang' => array((int) wp_count_posts('page')->publish, admin_url('edit.php?post_type=page')),
    ))));

    $doors = array();
    foreach (svst_admin_screens() as $slug => $s) {
        if ($slug !== SVST_ADMIN_PAGE) {
            $doors[] = array(svst_admin_url($slug), $s['icon'], $s['label'], $s['lead']);
        }
    }
    if (current_user_can('edit_theme_options')) {
        $doors[] = array(admin_url('nav-menus.php'), 'menu', 'Menu', 'Bốn vị trí menu của theme.');
    }
    if (current_user_can('manage_options')) {
        $doors[] = array(admin_url('options-general.php'), 'admin-site', 'Tên website', 'Tên, khẩu hiệu và biểu tượng của website.');
    }
    $html = '';
    foreach ($doors as [$url, $icon, $label, $lead]) {
        $html .= '<a href="' . esc_url($url) . '"><span class="dashicons dashicons-' . esc_attr($icon) . '" aria-hidden="true"></span><b>' . esc_html($label) . '</b><span>' . esc_html($lead) . '</span></a>';
    }
    svst_admin_card('Cài đặt', '', '<div class="svst-studio-doors">' . $html . '</div>');
    svst_admin_card('Kiểm tra', 'Dòng có dấu cam là việc nên làm.', svst_admin_checks((array) apply_filters('svst_admin_checks', svst_admin_basics())));
}

function svst_admin_basics(): array
{
    $theme = wp_get_theme();
    $tested = get_file_data(get_stylesheet_directory() . '/style.css', array('wp' => 'Tested up to'))['wp'];
    $cache = WP_CONTENT_DIR . '/cache/' . SVST_STORE;
    $writable = wp_is_writable(is_dir($cache) ? $cache : WP_CONTENT_DIR);
    $pretty = (string) get_option('permalink_structure') !== '';
    $next = (int) wp_next_scheduled('wp_version_check');
    $cron = !$next || $next > time() - DAY_IN_SECONDS;
    return array(
        array(is_wp_version_compatible((string) $theme->get('RequiresWP')), 'WordPress', 'Đang chạy ' . get_bloginfo('version') . '. Theme cần từ ' . $theme->get('RequiresWP') . ', đã thử tới ' . $tested . '.'),
        array(is_php_version_compatible((string) $theme->get('RequiresPHP')), 'PHP', 'Đang chạy ' . PHP_VERSION . ', theme cần từ ' . $theme->get('RequiresPHP') . '. Bộ nhớ ' . ini_get('memory_limit') . '.'),
        array($pretty, 'Đường dẫn tĩnh', $pretty ? 'Đang bật.' : 'Đang tắt nên các trang dữ liệu không mở được. Vào Cài đặt, Đường dẫn tĩnh, chọn "Tên bài viết".'),
        array($writable, 'Thư mục lưu tạm', 'wp-content/cache/' . SVST_STORE . ($writable ? ' ghi được.' : ' không ghi được, trang sẽ chậm. Cấp quyền ghi cho wp-content/cache.')),
        array($cron, 'Việc chạy theo giờ', $cron ? 'WP-Cron đang chạy.' : 'WP-Cron đã dừng hơn một ngày: bài hẹn giờ và dữ liệu nền có thể trễ.'),
        array(is_ssl(), 'HTTPS', is_ssl() ? 'Đang bật.' : 'Chưa bật. Nên bật để phiên đăng nhập của thành viên an toàn.'),
    );
}
