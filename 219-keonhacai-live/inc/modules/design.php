<?php
defined('ABSPATH') || exit;

const KNL_DESIGN_OPTION = 'knl_design';

const KNL_DESIGN_DEFAULTS = KNL_SITE['design'];

const KNL_PALETTES = KNL_SITE['palettes'];

const KNL_FONTS = KNL_SITE['fonts'];


const KNL_FONT_STACK = 'system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif';

const KNL_CSS_VARS = array(
    'brand' => '--knl-brand', 'bright' => '--knl-bright', 'accent' => '--knl-accent', 'live' => '--knl-live', 'header' => '--knl-header',
    'bg' => '--knl-bg', 'surface' => '--knl-surface', 'text' => '--knl-text', 'font' => '--knl-font', 'font_head' => '--knl-font-head',
    'size' => '--knl-fs', 'radius' => '--knl-radius', 'width' => '--knl-container',
);

function knl_design(?string $key = null)
{
    static $all = null;
    if ($all === null) {
        $saved = get_option(KNL_DESIGN_OPTION, array());
        $all = array_merge(KNL_DESIGN_DEFAULTS, is_array($saved) ? array_intersect_key($saved, KNL_DESIGN_DEFAULTS) : array());
    }
    return $key === null ? $all : ($all[$key] ?? null);
}

add_filter('knl_api_base', fn ($url) => (string) (knl_design('api_base') ?: $url));

function knl_design_css(): string
{
    $d = knl_design();
    $vars = array();
    foreach (array('brand', 'bright', 'accent', 'live', 'header', 'bg', 'surface', 'text') as $k) {
        if ($d[$k] !== KNL_DESIGN_DEFAULTS[$k]) {
            $vars[] = KNL_CSS_VARS[$k] . ': ' . $d[$k];
            if ($k === 'live') {
                $vars[] = '--knl-live-fill: color-mix(in srgb, ' . $d[$k] . ' 80%, #000)';
            }
        }
    }
    foreach (array('font', 'font_head') as $k) {
        if ($d[$k] !== KNL_DESIGN_DEFAULTS[$k]) {
            $vars[] = KNL_CSS_VARS[$k] . ': ' . knl_font_family($d[$k]);
        }
    }
    foreach (array('size', 'radius', 'width') as $k) {
        if ((int) $d[$k] !== (int) KNL_DESIGN_DEFAULTS[$k]) {
            $vars[] = KNL_CSS_VARS[$k] . ': ' . (int) $d[$k] . 'px';
        }
    }
    if (!$vars) {
        return '';
    }
    return ":root {\n    " . implode(";\n    ", $vars) . ";\n}\n";
}

function knl_design_file(): ?array
{
    $css = knl_design_css();
    if ($css === '') {
        return null;
    }
    $up = wp_upload_dir(null, false);
    if (!empty($up['error'])) {
        return null;
    }
    $name = 'design-' . substr(md5($css), 0, 10) . '.css';
    $dir = $up['basedir'] . '/' . KNL_STORE;
    if (!is_file("$dir/$name")) {
        if (!wp_mkdir_p($dir) || file_put_contents("$dir/$name.tmp", $css) === false || !rename("$dir/$name.tmp", "$dir/$name")) {
            return null;
        }
    }
    return array("$dir/$name", $up['baseurl'] . '/' . KNL_STORE . '/' . $name);
}

function knl_design_clear(): void
{
    $dir = wp_upload_dir(null, false)['basedir'] . '/' . KNL_STORE;
    foreach ((array) glob("$dir/design-*.css") as $file) {
        wp_delete_file($file);
    }
    if (is_dir($dir) && count((array) scandir($dir)) === 2) {
        rmdir($dir);
    }
}

add_action('switch_theme', 'knl_design_clear');
add_action('update_option_' . KNL_DESIGN_OPTION, 'knl_design_clear');
add_action('delete_option_' . KNL_DESIGN_OPTION, 'knl_design_clear');

add_action('wp_enqueue_scripts', function () {
    $file = knl_design_file();
    if ($file) {
        wp_enqueue_style('knl-design', $file[1], array('knl-app'), null);
    }
    wp_enqueue_script('knl-mode', knl_asset_url('js/mode.js'), array(), null, false);
    wp_localize_script('knl-mode', 'KNL_MODE', array('mode' => knl_design('mode')));
}, 30);

add_action('wp_head', function () {
    foreach (knl_font_preload((string) knl_design('font')) as $url) {
        echo '<link rel="preload" href="' . esc_url($url) . '" as="font" type="font/woff2" crossorigin>' . "\n";
    }
    $code = (string) knl_design('code_head');
    if ($code !== '') {
        echo $code . "\n";
    }
}, 1);

add_action('wp_body_open', function () {
    $code = knl_design('code_body');
    if ($code !== '') {
        echo $code . "\n";
    }
}, 1);

function knl_font_preload(string $slug): array
{
    $font = KNL_FONTS[$slug] ?? null;
    if (!$font || $font[2] === '') {
        return array();
    }
    $out = array();
    foreach (array('vietnamese', 'latin') as $subset) {
        foreach (array($font[2] . '-' . $subset, $font[2] . '-400-' . $subset) as $name) {
            if (is_file(KNL_DIR . '/assets/fonts/' . $name . '.woff2')) {
                $out[] = knl_asset_url('fonts/' . $name . '.woff2');
                break;
            }
        }
    }
    return $out;
}

function knl_font_family(string $slug): string
{
    $font = KNL_FONTS[$slug] ?? null;
    return $font && $font[1] !== '' ? '"' . $font[1] . '", ' . KNL_FONT_STACK : KNL_FONT_STACK;
}

function knl_logo(string $class = ''): string
{
    $d = knl_design();
    $name = get_bloginfo('name');
    $cls = trim('knl-brand ' . $class);
    if (has_custom_logo()) {
        return get_custom_logo();
    }
    if ($d['logo_id'] && ($img = wp_get_attachment_image_src((int) $d['logo_id'], 'full'))) {
        return sprintf('<a class="%s" href="%s" rel="home"><img src="%s" alt="%s" width="%d" height="%d"></a>', esc_attr($cls), esc_url(home_url('/')), esc_url($img[0]), esc_attr($name), (int) $img[1], (int) $img[2]);
    }
    static $size = null;
    $file = get_stylesheet_directory() . '/assets/img/logo.webp';
    $size = $size ?? ((is_readable($file) ? getimagesize($file) : false) ?: array(528, 120));
    return sprintf(
        '<a class="%s" href="%s" rel="home" aria-label="%s — Trang chủ"><img src="%s" alt="%s" width="%d" height="%d"></a>',
        esc_attr($cls),
        esc_url(home_url('/')),
        esc_attr(KNL_SITE['brand']),
        esc_url(knl_asset_url('img/logo.webp')),
        esc_attr(KNL_SITE['brand']),
        (int) $size[0],
        (int) $size[1]
    );
}

function knl_logo_src(): string
{
    $id = (int) (get_theme_mod('custom_logo') ?: knl_design('logo_id'));
    return ($id ? (string) wp_get_attachment_image_url($id, 'full') : '') ?: knl_asset_url('img/logo.webp');
}

function knl_socials(): array
{
    $out = array();
    foreach (array('facebook' => 'Facebook', 'telegram' => 'Telegram', 'youtube' => 'YouTube', 'tiktok' => 'TikTok') as $k => $label) {
        $url = (string) knl_design('social_' . $k);
        if ($url !== '') {
            $out[$label] = $url;
        }
    }
    return $out;
}

add_filter('knl_admin_screens', fn ($screens) => $screens + array(
    'knl-design' => array('label' => 'Giao diện', 'lead' => 'Màu sắc, chữ, bố cục, logo, SEO các trang chính và địa chỉ nguồn dữ liệu.', 'icon' => 'art', 'order' => 10, 'render' => 'knl_design_page'),
));

add_action('admin_init', function () {
    register_setting('knl_design', KNL_DESIGN_OPTION, array('type' => 'array', 'sanitize_callback' => 'knl_design_sanitize', 'default' => array()));
});

function knl_design_sanitize($in): array
{
    $in = is_array($in) ? wp_unslash($in) : array();
    if (!empty($in['_reset'])) {
        return array();
    }
    $out = array();
    $choice = array(
        'mode' => array('light', 'dark', 'auto'),
        'font' => array_keys(KNL_FONTS),
        'font_head' => array_keys(KNL_FONTS),
    );
    $range = array('size' => array(13, 16), 'radius' => array(0, 20), 'width' => array(960, 1600));
    foreach (KNL_DESIGN_DEFAULTS as $k => $def) {
        $v = $in[$k] ?? $def;
        if (isset($choice[$k])) {
            $v = in_array($v, $choice[$k], true) ? $v : $def;
        } elseif (isset($range[$k])) {
            $v = max($range[$k][0], min($range[$k][1], (int) $v));
        } elseif (in_array($k, array('home_banner', 'home_slider'), true)) {
            $v = $v ? 1 : 0;
        } elseif ($k === 'logo_id') {
            $v = absint($v);
        } elseif (str_starts_with($k, 'code_')) {
            $v = current_user_can('unfiltered_html') ? trim((string) $v) : (string) knl_design($k);
        } elseif (in_array($k, array('api_base', 'media_base'), true) || str_starts_with($k, 'social_')) {
            $v = esc_url_raw(trim((string) $v), array('https', 'http'));
            if ($v !== '' && in_array($k, array('api_base', 'media_base'), true)) {
                $v = trailingslashit($v);
            }
            if ($v === '' && !str_starts_with($k, 'social_')) {
                $v = $def;
            }
        } elseif (is_string($def) && str_starts_with($def, '#')) {
            $v = sanitize_hex_color((string) $v) ?: $def;
        } else {
            $v = sanitize_text_field((string) $v);
        }
        if ($v !== $def) {
            $out[$k] = $v;
        }
    }
    return $out;
}

add_action('update_option_' . KNL_DESIGN_OPTION, function ($old, $new) {
    $old = is_array($old) ? $old : array();
    $new = is_array($new) ? $new : array();
    if (($old['api_base'] ?? '') !== ($new['api_base'] ?? '')) {
        KNL_API::flush();
    }
    if (($old['media_base'] ?? '') !== ($new['media_base'] ?? '')) {
        KNL_Media::reset_missing();
    }
}, 10, 2);

add_action('admin_enqueue_scripts', function () {
    if (knl_admin_here() === 'knl-design') {
        wp_enqueue_media();
        wp_enqueue_style('knl-admin-design', knl_asset_url('css/admin-design.css'), array('knl-admin'), null);
        wp_enqueue_script('knl-admin-design', knl_asset_url('js/admin-design.js'), array('knl-admin'), null, array('in_footer' => true));
    }
}, 20);

function knl_design_page(): void
{
    $d = knl_design();
    $name = KNL_DESIGN_OPTION;
    $f = fn (string $k) => esc_attr($name . '[' . $k . ']');
    $id = fn (string $k) => esc_attr(str_replace('_', '-', $k));
    $color = function (string $k, string $label) use ($d, $f) {
        printf('<div class="knl-console-color"><label for="knl-c-%5$s">%1$s</label><input id="knl-c-%5$s" type="text" class="knl-console-picker" name="%2$s" value="%3$s" data-default-color="%4$s" data-var="%6$s"></div>', esc_html($label), $f($k), esc_attr($d[$k]), esc_attr(KNL_DESIGN_DEFAULTS[$k]), esc_attr($k), esc_attr(KNL_CSS_VARS[$k]));
    };
    $select = function (string $k, string $label, array $opts, string $help = '') use ($d, $f, $id) {
        echo '<tr><th><label for="knl-' . $id($k) . '">' . esc_html($label) . '</label></th><td><select id="knl-' . $id($k) . '" name="' . $f($k) . '">';
        foreach ($opts as $v => $l) {
            echo '<option value="' . esc_attr($v) . '"' . selected($d[$k], $v, false) . '>' . esc_html($l) . '</option>';
        }
        echo '</select>' . ($help ? '<p class="description">' . esc_html($help) . '</p>' : '') . '</td></tr>';
    };
    $range = function (string $k, string $label, int $min, int $max, string $unit = 'px') use ($d, $f) {
        printf('<tr><th><label for="knl-%1$s">%2$s</label></th><td><input id="knl-%1$s" type="range" min="%3$d" max="%4$d" name="%5$s" value="%6$d" data-out="%1$s"> <output id="knl-out-%1$s">%6$d</output> %7$s</td></tr>', esc_attr($k), esc_html($label), $min, $max, $f($k), (int) $d[$k], esc_html($unit));
    };
    $check = fn (string $k, string $label) => print(knl_admin_switch($name . '[' . $k . ']', (bool) $d[$k], $label));
    $text = function (string $k, string $label, string $type = 'text', string $help = '') use ($d, $f, $id) {
        printf('<tr><th><label for="knl-%1$s">%2$s</label></th><td><input id="knl-%1$s" class="regular-text" type="%3$s" name="%4$s" value="%5$s">%6$s</td></tr>', $id($k), esc_html($label), esc_attr($type), $f($k), esc_attr((string) $d[$k]), $help ? '<p class="description">' . esc_html($help) . '</p>' : '');
    };
    $fonts = array_map(fn ($x) => $x[0], KNL_FONTS);
    $logo = $d['logo_id'] ? wp_get_attachment_image_url((int) $d['logo_id'], 'medium') : '';
    ?>
        <form method="post" action="options.php">
            <?php settings_fields('knl_design'); ?>
            <div class="knl-console-grid">
                <div class="knl-console-card">
                    <nav class="knl-console-tabs">
                        <a href="#knl-tab-mau" aria-current="true">Màu sắc</a>
                        <a href="#knl-tab-chu">Chữ &amp; bố cục</a>
                        <a href="#knl-tab-logo">Logo &amp; chân trang</a>
                        <a href="#knl-tab-seo">SEO trang chính</a>
                        <a href="#knl-tab-nguon">Nguồn dữ liệu</a>
                        <a href="#knl-tab-ma">Mã chèn</a>
                    </nav>

                    <section id="knl-tab-mau" class="knl-console-panel">
                        <h2>Bộ màu có sẵn</h2>
                        <div class="knl-console-presets">
                            <?php foreach (KNL_PALETTES as $label => $p) : ?>
                                <button type="button" class="knl-console-preset" data-palette="<?php echo esc_attr(wp_json_encode($p)); ?>">
                                    <span><?php foreach (array_slice($p, 0, 5) as $c) : ?><i style="--knl-swatch: <?php echo esc_attr($c); ?>"></i><?php endforeach; ?></span><?php echo esc_html($label); ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                        <h2>Tuỳ chỉnh từng màu</h2>
                        <div class="knl-console-colors">
                            <?php
                            $color('brand', 'Màu chính (chữ, nút)');
                            $color('bright', 'Màu sáng (điểm nhấn, viền)');
                            $color('accent', 'Màu phụ (vàng nhấn)');
                            $color('live', 'Màu trực tiếp / lỗi');
                            $color('header', 'Nền cột menu bên trái');
                            $color('bg', 'Nền trang');
                            $color('surface', 'Nền thẻ nội dung');
                            $color('text', 'Màu chữ');
                            ?>
                        </div>
                        <table class="form-table">
                            <?php $select('mode', 'Chế độ mặc định', array('light' => 'Sáng', 'dark' => 'Tối', 'auto' => 'Theo thiết bị người xem')); ?>
                        </table>
                    </section>

                    <section id="knl-tab-chu" class="knl-console-panel" hidden>
                        <table class="form-table">
                            <?php
                            $select('font', 'Font nội dung', $fonts);
                            $select('font_head', 'Font tiêu đề', $fonts);
                            $range('size', 'Cỡ chữ cơ bản', 13, 16);
                            $range('radius', 'Bo góc khối', 0, 20);
                            $range('width', 'Độ rộng vùng nội dung', 960, 1600);
                            ?>
                            <tr><th>Hiển thị</th><td>
                                <?php
                                $check('home_banner', 'Dải tổng quan đầu trang chủ');
                                $check('home_slider', 'Băng chuyền trận nổi bật trang chủ');
                                ?>
                            </td></tr>
                        </table>
                    </section>

                    <section id="knl-tab-logo" class="knl-console-panel" hidden>
                        <table class="form-table">
                            <tr><th>Logo ảnh</th><td>
                                <input type="hidden" name="<?php echo $f('logo_id'); ?>" value="<?php echo (int) $d['logo_id']; ?>" data-logo-id>
                                <div class="knl-console-logo" data-logo-preview><?php echo $logo ? '<img src="' . esc_url($logo) . '" alt="">' : ''; ?></div>
                                <button type="button" class="button" data-logo-pick>Chọn ảnh</button>
                                <button type="button" class="button-link-delete" data-logo-clear<?php echo $d['logo_id'] ? '' : ' hidden'; ?>>Bỏ ảnh</button>
                                <p class="description">Để trống để dùng logo có sẵn của theme (<code>img/logo.webp</code>, favicon <code>img/favicon.ico, img/favicon-*.png</code>). Ảnh thay thế nên nền trong suốt, cao ~120px.</p>
                            </td></tr>
                            <?php
                            $text('logo_text', 'Chữ thương hiệu — phần đầu (mail, ảnh chia sẻ)');
                            $text('logo_hi', 'Chữ thương hiệu — phần tô màu');
                            ?>
                            <tr><th><label for="knl-foot-about">Giới thiệu ở chân trang</label></th><td><textarea id="knl-foot-about" class="large-text" rows="3" name="<?php echo $f('footer_about'); ?>"><?php echo esc_textarea($d['footer_about']); ?></textarea></td></tr>
                            <?php
                            $text('footer_note', 'Dòng lưu ý cuối trang');
                            $text('social_facebook', 'Facebook', 'url');
                            $text('social_telegram', 'Telegram', 'url');
                            $text('social_youtube', 'YouTube', 'url');
                            $text('social_tiktok', 'TikTok', 'url');
                            ?>
                        </table>
                        <p class="description">Tên website, khẩu hiệu: Cài đặt → Tổng quan. Biểu tượng trình duyệt (favicon): Giao diện → Tuỳ biến → Nhận dạng site.</p>
                    </section>

                    <section id="knl-tab-seo" class="knl-console-panel" data-wide hidden>
                        <h2>SEO trang chính</h2>
                        <?php knl_seo_fields(); ?>
                    </section>

                    <section id="knl-tab-nguon" class="knl-console-panel" hidden>
                        <table class="form-table">
                            <?php
                            $text('api_base', 'Địa chỉ API dữ liệu', 'url', 'Thư mục gốc chứa live.json, fixtures/, match/… Đổi nguồn: dán địa chỉ mới (cùng cấu trúc), lưu — bộ nhớ đệm cũ tự xoá.');
                            $text('media_base', 'Địa chỉ máy chủ ảnh', 'url', 'Thư mục gốc chứa teams/, leagues/, players/… (ảnh .webp).');
                            ?>
                        </table>
                        <p class="knl-console-hint">Kiểm tra kết nối và xoá bản lưu: <a href="<?php echo esc_url(knl_admin_url('knl-data')); ?>">mục Dữ liệu</a>.</p>
                    </section>

                    <section id="knl-tab-ma" class="knl-console-panel" hidden>
                        <?php if (current_user_can('unfiltered_html')) : ?>
                            <p>Mã thống kê, xác minh… (Google Analytics, Search Console, Facebook Pixel).</p>
                            <p><label for="knl-code-head"><b>Trong &lt;head&gt;</b></label><textarea id="knl-code-head" class="large-text code" rows="6" name="<?php echo $f('code_head'); ?>"><?php echo esc_textarea($d['code_head']); ?></textarea></p>
                            <p><label for="knl-code-body"><b>Ngay sau &lt;body&gt;</b></label><textarea id="knl-code-body" class="large-text code" rows="4" name="<?php echo $f('code_body'); ?>"><?php echo esc_textarea($d['code_body']); ?></textarea></p>
                        <?php else : ?>
                            <p>Tài khoản của bạn không có quyền chèn mã.</p>
                        <?php endif; ?>
                    </section>

                    <p class="submit">
                        <?php submit_button('Lưu thay đổi', 'primary', 'submit', false); ?>
                        <button type="submit" class="button" name="<?php echo $f('_reset'); ?>" value="1" data-confirm="Đưa mọi thiết lập giao diện về mặc định?">Về mặc định</button>
                    </p>
                </div>

                <aside class="knl-console-preview" aria-label="Xem trước">
                    <div class="knl-insight" data-preview data-radius-var="<?php echo esc_attr(KNL_CSS_VARS['radius']); ?>">
                        <div class="knl-insight-heading"><b><?php echo esc_html($d['logo_text']); ?><i><?php echo esc_html($d['logo_hi']); ?></i></b><span>Tỷ số</span><span class="knl-as-on">Trực tiếp</span><span>Lịch</span></div>
                        <div class="knl-insight-content">
                            <div class="knl-insight-slab">
                                <div class="knl-insight-record"><em>LIVE 67'</em><span>Arsenal</span><strong>2 - 1</strong><span>Chelsea</span></div>
                                <div class="knl-insight-record"><em class="knl-as-time">21:00</em><span>Real Madrid</span><strong class="knl-as-vs">vs</strong><span>Barcelona</span></div>
                            </div>
                            <a class="knl-insight-control">Xem trực tiếp</a> <span class="knl-insight-keyword">Nổi bật</span>
                        </div>
                    </div>
                    <p class="description">Xem trước màu và bo góc. <a href="<?php echo esc_url(home_url('/')); ?>" target="_blank">Mở trang chủ ↗</a></p>
                </aside>
            </div>
        </form>
    <?php
}
