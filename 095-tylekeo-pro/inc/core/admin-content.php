<?php
defined('ABSPATH') || exit;

add_filter('tlp_admin_screens', fn ($screens) => $screens + array(
    'tlp-content' => array('label' => 'Nội dung', 'lead' => 'Trang, bài, chuyên mục và menu đi kèm theme, cùng dữ liệu các theme khác đang cất lại.', 'icon' => 'media-document', 'order' => 70, 'render' => 'tlp_content_screen'),
));

tlp_admin_post('tlp_content', 'tlp-content', function () {
    $owner = sanitize_text_field(wp_unslash((string) ($_POST['delete'] ?? '')));
    if ($owner !== '') {
        $n = isset(tlp_parked_summary()[$owner]) ? tlp_parked_delete($owner) : 0;
        return 'Đã xoá hẳn ' . (int) $n . ' mục của theme khác.';
    }
    $log = tlp_content_sync(($_POST['mode'] ?? '') === 'restore' ? 'restore' : 'update');
    return $log === null
        ? new WP_Error('busy', 'Đang có một lần nhập nội dung khác chạy, hoặc site chưa có quản trị viên. Thử lại sau ít phút.')
        : tlp_content_said($log);
});

function tlp_content_said(array $log): string
{
    $labels = array('created' => 'tạo mới', 'updated' => 'cập nhật', 'kept' => 'giữ nguyên (đã sửa tay hoặc của site)', 'deleted' => 'bỏ qua (đã bị xoá)', 'categories' => 'chuyên mục mới', 'menus' => 'menu được điền', 'failed' => 'lỗi');
    $parts = array();
    foreach ($labels as $k => $label) {
        if (!empty($log[$k])) {
            $parts[] = (int) $log[$k] . ' ' . $label;
        }
    }
    return 'Nội dung theme: ' . ($parts ? implode(', ', $parts) : 'mọi thứ đã có sẵn') . '.';
}

add_action('admin_notices', function () {
    $state = isset($_GET['activated']) ? tlp_content_state() : array();
    if (!empty($state['log']) && ($state['at'] ?? 0) > time() - 120) {
        wp_admin_notice(
            '<strong>' . esc_html(TLP_SITE['brand']) . '</strong>: ' . esc_html(tlp_content_said($state['log'])) . ' <a href="' . esc_url(tlp_admin_url()) . '">Mở trang cài đặt của theme</a>',
            array('type' => 'success', 'dismissible' => true)
        );
    }
});

function tlp_content_status(int $id): array
{
    if (!$id) {
        return array('Chưa nhập', 'info', 0);
    }
    $p = get_post($id);
    if (!$p || $p->post_status === 'trash') {
        return array('Đã bị xoá', 'bad', 0);
    }
    if (tlp_post_owner($id) !== TLP_STORE) {
        return array('Của site, giữ nguyên', 'info', $id);
    }
    return tlp_content_untouched($p) ? array('Theo file', 'ok', $id) : array('Đã sửa tay, giữ nguyên', 'info', $id);
}

function tlp_content_rows(): array
{
    $data = tlp_content_files();
    $state = tlp_content_state();
    $rows = array();
    foreach ($data['categories'] as $slug => $cat) {
        $term = get_term_by('slug', $slug, 'category');
        $rows[] = array('Chuyên mục', $cat['name'], $slug, $term ? array('Có', 'ok') : array('Chưa có', 'bad'), $term ? get_edit_term_link($term) : '');
    }
    foreach ($data['pages'] as $slug => $page) {
        $s = tlp_content_status((int) ($state['pages'][$slug] ?? 0));
        $rows[] = array('Trang', $page['title'], $slug, $s, $s[2] ? get_edit_post_link($s[2]) : '');
    }
    foreach ($data['posts'] as $post) {
        $s = tlp_content_status((int) ($state['posts'][$post['slug']] ?? 0));
        $rows[] = array('Bài viết', $post['title'], $post['slug'], $s, $s[2] ? get_edit_post_link($s[2]) : '');
    }
    $locations = (array) get_theme_mod('nav_menu_locations', array());
    foreach ($data['menus'] as $loc => $menu) {
        $m = wp_get_nav_menu_object((int) ($locations[tlp_menu_location($loc)] ?? 0));
        $rows[] = array('Menu', TLP_MENUS[$loc], $loc, $m ? array('Đã gán: ' . $m->name, 'ok') : array('Chưa gán', 'bad'), admin_url('nav-menus.php'));
    }
    return $rows;
}

function tlp_content_screen(): void
{
    $state = tlp_content_state();
    $last = !empty($state['at']) ? 'Lần nhập gần nhất: ' . wp_date('H:i d/m/Y', (int) $state['at']) . '.' : 'Chưa nhập lần nào.';
    if (($state['hash'] ?? '') !== TLP_SITE['content']) {
        $last .= ' File nội dung đã thay đổi, sẽ tự đồng bộ ở lần tải trang tới.';
    }
    tlp_admin_card('Nội dung đi kèm theme', $last, tlp_admin_form('tlp_content', '<div class="tlp-studio-actions">'
        . '<button class="button button-primary" name="mode" value="update">Đồng bộ</button>'
        . '<button class="button" name="mode" value="restore" data-confirm="Tạo lại cả các mục đã xoá, đưa trang và bài chưa sửa về bản gốc, điền lại menu của theme?">Khôi phục bản gốc</button></div>'
        . '<p class="tlp-studio-hint">Đồng bộ: tạo phần thiếu, cập nhật phần chưa ai sửa. Khôi phục: tạo lại cả phần đã xoá.</p>'));

    $html = '';
    foreach (tlp_content_rows() as [$kind, $title, $slug, $s, $link]) {
        $html .= '<tr><td>' . esc_html($kind) . '</td><td>' . ($link ? '<a href="' . esc_url($link) . '">' . esc_html($title) . '</a>' : esc_html($title)) . '</td><td><code>' . esc_html($slug)
            . '</code></td><td><span class="tlp-studio-tag tlp-studio-' . esc_attr($s[1]) . '">' . esc_html($s[0]) . '</span></td></tr>';
    }
    tlp_admin_card('Từng mục', '', '<table class="widefat striped"><thead><tr><th>Loại</th><th>Tiêu đề</th><th>Đường dẫn / vị trí</th><th>Trạng thái</th></tr></thead><tbody>' . $html . '</tbody></table>');

    $html = '';
    foreach (tlp_parked_summary() as $owner => [$posts, $terms]) {
        $html .= '<tr><td>' . esc_html($owner) . '</td><td>' . (int) $posts . '</td><td>' . (int) $terms . '</td><td><button class="button button-link-delete" name="delete" value="' . esc_attr($owner)
            . '" data-confirm="Xoá hẳn dữ liệu của theme này? Không lấy lại được.">Xoá hẳn</button></td></tr>';
    }
    if ($html !== '') {
        tlp_admin_card(
            'Dữ liệu của theme khác',
            'Đang được cất đi và trả lại nguyên vẹn khi bạn kích hoạt theme đó. Xoá hẳn thì lần sau theme đó tạo lại nội dung gốc, phần đã sửa tay và bài tự động của nó mất.',
            tlp_admin_form('tlp_content', '<table class="widefat striped"><thead><tr><th>Theme</th><th>Trang, bài viết</th><th>Chuyên mục, thẻ, menu</th><th></th></tr></thead><tbody>' . $html . '</tbody></table>')
        );
    }
}
