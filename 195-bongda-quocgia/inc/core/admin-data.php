<?php
defined('ABSPATH') || exit;

function bzqg_admin_source(): array
{
    return (array) apply_filters('bzqg_admin_source', array());
}

add_filter('bzqg_admin_screens', fn ($screens) => $screens + (bzqg_admin_source() ? array(
    'bzqg-data' => array('label' => 'Dữ liệu', 'lead' => 'Kết nối tới nguồn dữ liệu và bản lưu trên máy chủ này.', 'icon' => 'database', 'order' => 80, 'render' => 'bzqg_data_screen'),
) : array()));

add_filter('bzqg_admin_checks', function ($rows) {
    if ($source = bzqg_admin_source()) {
        [$ok, $text] = $source['probe']();
        $rows[] = array($ok, 'Nguồn dữ liệu', $text);
    }
    return $rows;
});

bzqg_admin_post('bzqg_data_flush', 'bzqg-data', function () {
    bzqg_admin_source()['flush']();
    do_action('bzqg_admin_flushed');
    return 'Đã xoá bản lưu. Dữ liệu được tải lại ở lượt xem tiếp theo.';
});

function bzqg_data_stored(): array
{
    $dir = WP_CONTENT_DIR . '/cache/' . BZQG_STORE;
    $files = $bytes = 0;
    if (is_dir($dir)) {
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)) as $f) {
            $files++;
            $bytes += (int) @$f->getSize();
        }
    }
    return array($files, $bytes);
}

function bzqg_data_checks(array $source): array
{
    $host = (string) wp_parse_url($source['url'], PHP_URL_HOST);
    $ip = gethostbyname($host);
    $http = new WP_Http();
    $blocked = $http->block_request($source['url']);
    $off = array_intersect(array_map('trim', explode(',', (string) ini_get('disable_functions'))), array('curl_exec', 'curl_multi_exec', 'curl_init'));
    $curl = function_exists('curl_version') ? curl_version() : null;
    [$ok, $text] = $source['probe']();
    $store = WP_CONTENT_DIR . '/cache/' . BZQG_STORE;
    $writable = wp_is_writable(is_dir($store) ? $store : WP_CONTENT_DIR . '/cache');
    return array(
        array($ok, 'Đọc thử', $text),
        array($writable, 'Thư mục lưu', $writable ? 'Ghi được.' : 'Máy chủ không ghi được vào wp-content/cache/' . BZQG_STORE . ', trang vẫn chạy nhưng chậm hơn. Cấp quyền ghi cho tài khoản chạy PHP.'),
        array($ip !== $host || filter_var($host, FILTER_VALIDATE_IP) !== false, 'Tên miền nguồn', $ip !== $host ? $host . ' trỏ tới ' . $ip . '.' : $host . ': máy chủ không phân giải được tên miền, báo nhà cung cấp hosting.'),
        array(!$blocked, 'Kết nối ra ngoài', $blocked ? 'wp-config.php đang chặn (WP_HTTP_BLOCK_EXTERNAL). Thêm ' . $host . ' vào WP_ACCESSIBLE_HOSTS.' : 'Không bị chặn.'),
        array($curl && !$off, 'cURL', !$curl ? 'Chưa có, cần bật php-curl.' : ($off ? 'Hosting đang tắt: ' . implode(', ', $off) . '.' : $curl['version'] . ', ' . $curl['ssl_version'] . '.')),
    );
}

function bzqg_data_screen(): void
{
    $source = bzqg_admin_source();
    [$files, $bytes] = bzqg_data_stored();
    bzqg_admin_card('Nguồn', $source['url'], bzqg_admin_checks(bzqg_data_checks($source)));
    bzqg_admin_card(
        'Bản lưu',
        number_format_i18n($files) . ' file, ' . size_format($bytes, 1) . ' trong wp-content/cache/' . BZQG_STORE . '. Bản lưu tự làm mới, chỉ cần xoá khi dữ liệu hiển thị sai.',
        bzqg_admin_form('bzqg_data_flush', '<button class="button" data-confirm="Xoá toàn bộ bản lưu? Vài lượt xem đầu tiên sau đó sẽ chậm hơn.">Xoá và tải lại</button>')
    );
}
