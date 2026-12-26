<?php
defined('ABSPATH') || exit;

const UTDC_SEO_PAGES = array(
    'home' => array(
        'label' => 'Trang chủ',
        'title' => 'Nhà Cái Uy Tín Đối Chiếu — Tỷ số bóng đá trực tuyến, lịch thi đấu, kết quả',
        'desc' => 'Tỷ số bóng đá trực tuyến nhanh nhất, lịch thi đấu, kết quả, bảng xếp hạng, tỷ lệ kèo và xem trực tiếp các giải hàng đầu, cập nhật từng phút trên Nhà Cái Uy Tín Đối Chiếu.',
        'short' => 'Lịch thi đấu, kết quả, bảng xếp hạng và livestream — cập nhật từng phút.',
        'keys' => 'Nhà cái uy tín so sánh giá, tỷ số bóng đá, tỷ số trực tuyến, livescore, lịch thi đấu bóng đá, kết quả bóng đá, bảng xếp hạng',
    ),
    'live' => array(
        'label' => 'Tỷ số trực tuyến',
        'title' => 'Tỷ số trực tuyến — Livescore bóng đá hôm nay | Nhà Cái Uy Tín Đối Chiếu',
        'desc' => 'Tỷ số bóng đá trực tuyến các trận đang diễn ra: bàn thắng, thẻ phạt, phạt góc và diễn biến cập nhật theo thời gian thực, không cần tải lại trang.',
        'short' => 'Tự động cập nhật bàn thắng, thẻ phạt từng phút — không cần tải lại trang.',
        'keys' => 'tỷ số trực tuyến, livescore, tỷ số bóng đá hôm nay, kết quả trực tuyến, Nhà cái uy tín so sánh giá',
    ),
    'stream' => array(
        'label' => 'Xem trực tiếp',
        'title' => 'Xem trực tiếp bóng đá HD, bình luận tiếng Việt | Nhà Cái Uy Tín Đối Chiếu',
        'desc' => 'Xem trực tiếp bóng đá và thể thao chất lượng HD, mượt trên điện thoại, bình luận tiếng Việt; lịch phát sóng các trận hôm nay và ngày mai cập nhật liên tục.',
        'short' => 'Livestream bóng đá và thể thao HD, bình luận tiếng Việt, phát mượt trên mọi thiết bị.',
        'keys' => 'xem trực tiếp bóng đá, trực tiếp bóng đá, livestream bóng đá, xem bóng đá online, link xem bóng đá, Nhà cái uy tín so sánh giá tv',
    ),
    'fixtures' => array(
        'label' => 'Lịch thi đấu',
        'title' => 'Lịch thi đấu bóng đá hôm nay %date% | Nhà Cái Uy Tín Đối Chiếu',
        'desc' => 'Lịch thi đấu bóng đá hôm nay %date%: giờ bóng lăn, cặp đấu Ngoại hạng Anh, La Liga, Serie A, Bundesliga, Champions League, V-League và các giải khác.',
        'short' => 'Giờ bóng lăn và cặp đấu của tất cả các giải, theo giờ Việt Nam.',
        'keys' => 'lịch thi đấu bóng đá, lịch thi đấu hôm nay, lịch bóng đá, LTĐ, lịch thi đấu ngoại hạng anh',
    ),
    'results' => array(
        'label' => 'Kết quả',
        'title' => 'Kết quả bóng đá %date% — KQBĐ mới nhất | Nhà Cái Uy Tín Đối Chiếu',
        'desc' => 'Kết quả bóng đá %date%: tỷ số chung cuộc, tỷ số hiệp một, loạt sút luân lưu và diễn biến chính của tất cả các giải đấu, cập nhật ngay khi trận kết thúc.',
        'short' => 'Tỷ số chung cuộc, hiệp một và luân lưu của mọi trận đấu.',
        'keys' => 'kết quả bóng đá, kqbd, kết quả bóng đá hôm qua, kết quả bóng đá đêm qua, tỷ số bóng đá',
    ),
    'odds' => array(
        'label' => 'Tỷ lệ kèo',
        'title' => 'Tỷ lệ kèo bóng đá hôm nay %date% | Nhà Cái Uy Tín Đối Chiếu',
        'desc' => 'Tỷ lệ kèo bóng đá %date% và 7 ngày tới: kèo châu Á, tài xỉu, 1X2 cả trận và hiệp một, kèm mũi tên tăng giảm so với giá mở cửa của từng trận.',
        'short' => 'Kèo châu Á, tài xỉu, 1X2 trong 7 ngày — mũi tên xanh/đỏ cho biết giá tăng hay giảm.',
        'keys' => 'tỷ lệ kèo, tỷ lệ kèo bóng đá, kèo châu á, kèo tài xỉu, kèo 1x2, keo nha cai',
    ),
    'standings' => array(
        'label' => 'Bảng xếp hạng',
        'title' => 'Bảng xếp hạng bóng đá mới nhất — BXH | Nhà Cái Uy Tín Đối Chiếu',
        'desc' => 'Bảng xếp hạng bóng đá mới nhất: điểm số, hiệu số, phong độ 5 trận gần nhất của Ngoại hạng Anh, La Liga, Serie A, Bundesliga, Ligue 1, V-League.',
        'short' => 'Điểm số, hiệu số và phong độ 5 trận gần nhất của từng đội.',
        'keys' => 'bảng xếp hạng bóng đá, bxh, bảng xếp hạng ngoại hạng anh, bxh la liga, bxh serie a',
    ),
    'leagues' => array(
        'label' => 'Giải đấu',
        'title' => 'Giải đấu bóng đá theo quốc gia | Nhà Cái Uy Tín Đối Chiếu',
        'desc' => 'Danh sách giải đấu bóng đá theo quốc gia: lịch thi đấu, kết quả, bảng xếp hạng, thống kê mùa giải và vua phá lưới của từng giải, cập nhật liên tục.',
        'short' => 'Chọn giải để xem lịch, kết quả, bảng xếp hạng, thống kê và cầu thủ.',
        'keys' => 'giải đấu bóng đá, danh sách giải đấu, vua phá lưới, thống kê bóng đá, mùa giải',
    ),
    'news' => array(
        'label' => 'Tin tức',
        'title' => 'Tin tức bóng đá mới nhất, nhận định trận đấu | Nhà Cái Uy Tín Đối Chiếu',
        'desc' => 'Tin tức bóng đá mới nhất trong ngày: nhận định trận đấu, phân tích chiến thuật, cẩm nang và kiến thức bóng đá về các giải hàng đầu châu Âu và Việt Nam.',
        'short' => 'Nhận định, chuyển nhượng và hậu trường sân cỏ.',
        'keys' => 'tin tức bóng đá, tin bóng đá, nhận định bóng đá, tin chuyển nhượng, Nhà cái uy tín so sánh giá',
    ),
) + (UTDC_SITE['seo_pages'] ?? array());

const UTDC_SEO_FIELDS = array('title', 'desc', 'short', 'keys');

function utdc_seo_text(string $page, string $field, string $fallback = ''): string
{
    static $opt = null;
    $opt ??= (array) get_option('utdc_seo', array());
    $value = trim((string) ($opt[$page][$field] ?? ''));
    if ($value === '') {
        $value = UTDC_SITE['seo'][$page][$field] ?? UTDC_SEO_PAGES[$page][$field] ?? $fallback;
    }
    if (str_contains($value, '%date%')) {
        $date = (string) (utdc_ctx()['date'] ?? '');
        $value = str_replace('%date%', $date !== '' ? date('d/m/Y', strtotime($date)) : '', $value);
        $value = trim(preg_replace('/\s{2,}/u', ' ', $value));
    }
    return $value;
}

function utdc_seo_page(): string
{
    $ctx = utdc_ctx();
    $view = $ctx['view'];
    if (!isset(UTDC_SEO_PAGES[$view]) || !$ctx['canonical'] || !empty($ctx['noindex'])) {
        return '';
    }
    $base = $view === 'home' ? home_url('/') : utdc_url($view);
    return untrailingslashit($ctx['canonical']) === untrailingslashit($base) ? $view : '';
}

add_action('template_redirect', function () {
    $page = utdc_seo_page();
    if ($page === '') {
        return;
    }
    utdc_ctx(array(
        'h1' => utdc_ctx()['title'],
        'title' => utdc_seo_text($page, 'title'),
        'self_title' => true,
        'desc' => utdc_seo_text($page, 'desc'),
        'keys' => utdc_seo_text($page, 'keys'),
    ));
}, 6);

add_action('admin_init', function () {
    register_setting('utdc_design', 'utdc_seo', array(
        'type' => 'array',
        'default' => array(),
        'sanitize_callback' => function ($in) {
            $out = array();
            foreach (UTDC_SEO_PAGES as $page => $def) {
                foreach (UTDC_SEO_FIELDS as $field) {
                    $v = str_replace('%date%', '{date}', (string) ($in[$page][$field] ?? ''));
                    $v = str_replace('{date}', '%date%', trim(sanitize_text_field($v)));
                    if ($v !== '' && $v !== $def[$field]) {
                        $out[$page][$field] = $v;
                    }
                }
            }
            return $out;
        },
    ));
});

function utdc_seo_fields(): void
{
    $opt = (array) get_option('utdc_seo', array());
    $limits = array('title' => 60, 'desc' => 160, 'short' => 120, 'keys' => 0);
    $labels = array('title' => 'Tiêu đề SEO (title)', 'desc' => 'Mô tả SEO (meta description)', 'short' => 'Mô tả ngắn (hiện dưới tiêu đề trang)', 'keys' => 'Từ khoá (keywords, cách nhau bằng dấu phẩy)');
    ?>
    <p>Mỗi trang chính có tiêu đề, mô tả SEO, mô tả ngắn và từ khoá. Để trống một ô sẽ dùng nội dung mặc định (đã điền sẵn). <code>%date%</code> được thay bằng ngày của trang (lịch thi đấu, kết quả, tỷ lệ kèo).</p>
    <?php foreach (UTDC_SEO_PAGES as $page => $def) :
        $url = $page === 'home' ? home_url('/') : utdc_url($page); ?>
        <div class="utdc-manage-seo">
            <h2><?php echo esc_html($def['label']); ?> <a href="<?php echo esc_url($url); ?>" target="_blank"><?php echo esc_html(wp_parse_url($url, PHP_URL_PATH)); ?></a>
                <?php if (function_exists('utdc_page_path') && ($holder = get_page_by_path(utdc_page_path($page)))) : ?>
                    · <a href="<?php echo esc_url(get_edit_post_link($holder->ID)); ?>">Sửa nội dung cuối trang</a>
                <?php endif; ?></h2>
            <table class="form-table" role="presentation"><tbody>
                <?php foreach (UTDC_SEO_FIELDS as $field) :
                    $id = 'utdc-seo-' . $page . '-' . $field;
                    $value = (string) ($opt[$page][$field] ?? $def[$field]); ?>
                    <tr>
                        <th scope="row"><label for="<?php echo esc_attr($id); ?>"><?php echo esc_html($labels[$field]); ?></label></th>
                        <td>
                            <?php if ($field === 'desc') : ?>
                                <textarea id="<?php echo esc_attr($id); ?>" name="utdc_seo[<?php echo esc_attr($page); ?>][<?php echo esc_attr($field); ?>]" rows="2" class="large-text" data-limit="<?php echo (int) $limits[$field]; ?>"><?php echo esc_textarea($value); ?></textarea>
                            <?php else : ?>
                                <input id="<?php echo esc_attr($id); ?>" type="text" name="utdc_seo[<?php echo esc_attr($page); ?>][<?php echo esc_attr($field); ?>]" value="<?php echo esc_attr($value); ?>" class="large-text" data-limit="<?php echo (int) $limits[$field]; ?>">
                            <?php endif; ?>
                            <?php if ($limits[$field]) : ?><p class="description"><span data-count></span> / khuyên dùng ≤ <?php echo (int) $limits[$field]; ?> ký tự</p><?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody></table>
        </div>
    <?php endforeach;
}

const UTDC_SEO_PLUGINS = array(
    'seo-by-rank-math' => 'Rank Math', 'wordpress-seo' => 'Yoast SEO', 'wordpress-seo-premium' => 'Yoast SEO',
    'all-in-one-seo-pack' => 'All in One SEO', 'all-in-one-seo-pack-pro' => 'All in One SEO', 'wp-seopress' => 'SEOPress',
    'autodescription' => 'The SEO Framework', 'slim-seo' => 'Slim SEO', 'smartcrawl-seo' => 'SmartCrawl',
    'wpmu-dev-seo' => 'SmartCrawl', 'squirrly-seo' => 'Squirrly SEO',
);

function utdc_seo_plugin(): string
{
    static $found = null;
    if ($found === null) {
        $found = '';
        $active = array_merge((array) get_option('active_plugins', array()), array_keys((array) get_site_option('active_sitewide_plugins', array())));
        foreach ($active as $file) {
            $dir = strtok((string) $file, '/');
            if (isset(UTDC_SEO_PLUGINS[$dir]) && is_file(WP_PLUGIN_DIR . '/' . $file)) {
                $found = $dir;
                break;
            }
        }
    }
    return $found;
}

function utdc_seo_owned(): bool
{
    return utdc_view() !== '' || utdc_seo_plugin() === '';
}

add_action('template_redirect', function () {
    $plugin = utdc_seo_plugin();
    if ($plugin === '' || utdc_view() === '') {
        return;
    }
    if ($plugin === 'seo-by-rank-math') {
        add_action('rank_math/head', function () {
            global $wp_filter;
            foreach ($wp_filter['rank_math/head']->callbacks ?? array() as $priority => $callbacks) {
                foreach ($callbacks as $cb) {
                    $fn = $cb['function'];
                    $name = is_array($fn) ? (is_string($fn[1]) ? $fn[1] : '') : (is_string($fn) ? $fn : '');
                    if (!in_array($name, array('_wp_render_title_tag', 'webmaster_tools_authentication'), true) && !($fn instanceof Closure)) {
                        remove_action('rank_math/head', $fn, $priority);
                    }
                }
            }
        }, PHP_INT_MIN);
        return;
    }
    if (str_starts_with($plugin, 'wordpress-seo')) {
        add_filter('wpseo_frontend_presenters', fn ($presenters) => array_values(array_filter((array) $presenters, fn ($p) => is_object($p)
            && (str_contains(get_class($p), '\\Webmaster\\') || str_ends_with(get_class($p), '\\Title_Presenter')))), PHP_INT_MAX);
        add_filter('wpseo_title', fn () => wp_get_document_title(), PHP_INT_MAX);
        add_filter('wpseo_json_ld_output', '__return_false', PHP_INT_MAX);
        return;
    }
    add_action('wp_head', function () use ($plugin) {
        global $wp_filter;
        $dir = wp_normalize_path(WP_PLUGIN_DIR . '/' . $plugin . '/');
        foreach ($wp_filter['wp_head']->callbacks ?? array() as $priority => $callbacks) {
            foreach ($callbacks as $cb) {
                try {
                    $fn = $cb['function'];
                    $ref = is_array($fn) ? new ReflectionMethod($fn[0], $fn[1]) : (is_string($fn) && str_contains($fn, '::') ? new ReflectionMethod($fn) : new ReflectionFunction($fn));
                    if (str_starts_with(wp_normalize_path((string) $ref->getFileName()), $dir)) {
                        remove_action('wp_head', $fn, $priority);
                    }
                } catch (ReflectionException $e) {
                    continue;
                }
            }
        }
    }, PHP_INT_MIN);
}, 20);

function utdc_seo(): array
{
    static $s = null;
    if ($s !== null) {
        return $s;
    }
    $s = array(
        'title' => html_entity_decode(wp_get_document_title(), ENT_QUOTES, 'UTF-8'), 'desc' => '', 'keys' => '', 'url' => '', 'type' => 'website',
        'page' => 'WebPage', 'image' => null, 'published' => '', 'modified' => '', 'section' => '', 'tags' => array(), 'author' => array(),
        'minutes' => 0, 'prev' => '', 'next' => '', 'article' => '', 'match' => null, 'noindex' => false,
    );
    $view = utdc_view();
    if ($view !== '') {
        $ctx = utdc_ctx();
        $s['desc'] = (string) $ctx['desc'];
        $s['keys'] = (string) ($ctx['keys'] ?? '');
        $s['noindex'] = !empty($ctx['noindex']);
        $s['url'] = $s['noindex'] ? '' : (string) $ctx['canonical'];
        $s['page'] = in_array($view, array('live', 'fixtures', 'results', 'odds', 'standings', 'leagues', 'league', 'news', 'stream'), true) ? 'CollectionPage'
            : ($view === 'account' ? 'ProfilePage' : 'WebPage');
        [$url, $w, $h] = utdc_og_image();
        $s['image'] = array('url' => $url, 'width' => $w, 'height' => $h, 'alt' => utdc_strip_brand($s['title']));
        if ($view === 'news') {
            utdc_seo_paging($s);
        }
    } elseif (is_singular()) {
        $post = get_queried_object();
        $s['url'] = (string) get_permalink($post);
        $s['desc'] = post_password_required($post) ? '' : (utdc_post_seo('desc') ?: (has_excerpt($post) ? get_the_excerpt($post) : wp_trim_words(wp_strip_all_tags(strip_shortcodes($post->post_content)), 32, '…')));
        $s['keys'] = utdc_post_seo('keywords');
        $s['published'] = get_post_time(DATE_ATOM, true, $post);
        $s['modified'] = get_post_modified_time(DATE_ATOM, true, $post);
        $thumb = has_post_thumbnail($post) ? (int) get_post_thumbnail_id($post) : 0;
        if ($thumb && ($src = wp_get_attachment_image_src($thumb, 'full'))) {
            $s['image'] = array('url' => $src[0], 'width' => (int) $src[1], 'height' => (int) $src[2],
                'alt' => trim((string) get_post_meta($thumb, '_wp_attachment_image_alt', true)) ?: wp_strip_all_tags(get_the_title($post)), 'mime' => (string) get_post_mime_type($thumb));
        }
        if (is_singular('post')) {
            $s['type'] = 'article';
            $s['article'] = function_exists('utdc_post_match_ref') && utdc_post_match_ref($post->ID) ? 'NewsArticle' : 'Article';
            $cats = get_the_category($post->ID);
            $s['section'] = $cats ? $cats[0]->name : '';
            $tags = get_the_tags($post->ID);
            $s['tags'] = is_array($tags) ? wp_list_pluck($tags, 'name') : array();
            $s['author'] = array('name' => get_the_author_meta('display_name', (int) $post->post_author), 'url' => get_author_posts_url((int) $post->post_author));
            $s['minutes'] = max(1, (int) ceil(count(preg_split('/\s+/u', wp_strip_all_tags($post->post_content), -1, PREG_SPLIT_NO_EMPTY)) / 220));
        } else {
            $s['page'] = array('gioi-thieu' => 'AboutPage', 'lien-he' => 'ContactPage')[$post->post_name] ?? 'WebPage';
        }
    } elseif (is_category() || is_tag() || is_tax()) {
        $term = get_queried_object();
        $s['desc'] = trim((string) get_term_meta($term->term_id, 'rank_math_description', true)) ?: trim(wp_strip_all_tags(term_description($term)))
            ?: $term->name . ': tin tức, nhận định trận đấu, phân tích phong độ và lực lượng mới nhất, cập nhật liên tục trên ' . get_bloginfo('name') . '.';
        $link = get_term_link($term);
        $s['url'] = is_wp_error($link) ? '' : $link;
        $s['page'] = 'CollectionPage';
        utdc_seo_paging($s);
    } elseif (is_search()) {
        $s['desc'] = 'Kết quả tìm kiếm “' . get_search_query(false) . '” trên ' . get_bloginfo('name') . ': nhận định, tin tức và kiến thức bóng đá.';
        $s['page'] = 'SearchResultsPage';
        $s['noindex'] = true;
    } elseif (is_author()) {
        $s['page'] = 'ProfilePage';
        $s['noindex'] = true;
    } elseif (is_404()) {
        $s['noindex'] = true;
    } elseif (is_archive()) {
        $s['page'] = 'CollectionPage';
        $s['noindex'] = true;
    }
    if (!$s['image']) {
        [$url, $w, $h] = utdc_og_image();
        $s['image'] = array('url' => $url, 'width' => $w, 'height' => $h, 'alt' => utdc_strip_brand($s['title']) ?: get_bloginfo('name'));
    }
    $s['image']['mime'] = ($s['image']['mime'] ?? '') ?: (wp_check_filetype((string) strtok($s['image']['url'], '?'))['type'] ?: 'image/jpeg');
    $s['desc'] = trim((string) preg_replace('/\s+/u', ' ', html_entity_decode((string) $s['desc'], ENT_QUOTES, 'UTF-8')));
    return $s = (array) apply_filters('utdc_seo', $s);
}

function utdc_seo_paging(array &$s): void
{
    global $wp_query;
    $paged = max(1, (int) get_query_var('paged'));
    $max = (int) $wp_query->max_num_pages;
    $base = $s['url'] !== '' ? trailingslashit(preg_replace('~/page/\d+/?$~', '', $s['url'])) : '';
    if ($base === '') {
        return;
    }
    $at = fn (int $n) => $n > 1 ? $base . 'page/' . $n . '/' : $base;
    $s['url'] = $at($paged);
    $s['prev'] = $paged > 1 ? $at($paged - 1) : '';
    $s['next'] = $paged < $max ? $at($paged + 1) : '';
}

add_action('template_redirect', function () {
    if (utdc_seo_owned()) {
        remove_action('wp_head', 'rel_canonical');
        remove_action('wp_head', 'wp_robots', 1);
    }
}, 30);

function utdc_seo_robots(): string
{
    $s = utdc_seo();
    $base = !get_option('blog_public') ? array('noindex' => true, 'nofollow' => true)
        : ($s['noindex'] ? array('noindex' => true, 'follow' => true)
            : array('index' => true, 'follow' => true, 'max-snippet' => '-1', 'max-image-preview' => 'large', 'max-video-preview' => '-1'));
    $robots = (array) apply_filters('wp_robots', $base);
    if (!empty($robots['noindex']) || !empty($base['noindex'])) {
        $robots['noindex'] = true;
        unset($robots['index'], $robots['max-snippet'], $robots['max-image-preview'], $robots['max-video-preview']);
    }
    $out = array();
    foreach ($robots as $k => $v) {
        if ($v === true) {
            $out[] = $k;
        } elseif (is_string($v) && $v !== '') {
            $out[] = $k . ':' . $v;
        }
    }
    return implode(', ', $out);
}

add_action('wp_head', 'utdc_seo_head', 1);

function utdc_seo_head(): void
{
    if (!utdc_seo_owned()) {
        return;
    }
    if (is_404()) {
        echo '<meta name="robots" content="noindex, follow">' . "\n";
        return;
    }
    $s = utdc_seo();
    $meta = function (string $attr, string $key, $value): void {
        $value = trim((string) $value);
        if ($value !== '') {
            printf('<meta %s="%s" content="%s">' . "\n", $attr, esc_attr($key), esc_attr($value));
        }
    };
    $meta('name', 'robots', utdc_seo_robots());
    $meta('name', 'description', $s['desc']);
    $meta('name', 'keywords', $s['keys']);
    if ($s['url'] !== '') {
        printf('<link rel="canonical" href="%s">' . "\n", esc_url($s['url']));
    }
    foreach (array('prev', 'next') as $rel) {
        if ($s[$rel] !== '') {
            printf('<link rel="%s" href="%s">' . "\n", $rel, esc_url($s[$rel]));
        }
    }
    $meta('property', 'og:locale', 'vi_VN');
    $meta('property', 'og:type', $s['type']);
    $meta('property', 'og:title', $s['title']);
    $meta('property', 'og:description', $s['desc']);
    $meta('property', 'og:url', $s['url']);
    $meta('property', 'og:site_name', get_bloginfo('name'));
    $meta('property', 'og:updated_time', $s['modified']);
    $img = $s['image'];
    $meta('property', 'og:image', $img['url']);
    if (str_starts_with($img['url'], 'https://')) {
        $meta('property', 'og:image:secure_url', $img['url']);
    }
    $meta('property', 'og:image:width', $img['width'] ?: '');
    $meta('property', 'og:image:height', $img['height'] ?: '');
    $meta('property', 'og:image:alt', $img['alt']);
    $meta('property', 'og:image:type', $img['mime']);
    if ($s['type'] === 'article') {
        $meta('property', 'article:publisher', function_exists('utdc_design') ? utdc_design('social_facebook') : '');
        foreach ($s['tags'] as $tag) {
            $meta('property', 'article:tag', $tag);
        }
        $meta('property', 'article:section', $s['section']);
        $meta('property', 'article:published_time', $s['published']);
        $meta('property', 'article:modified_time', $s['modified']);
    }
    $meta('name', 'twitter:card', 'summary_large_image');
    $meta('name', 'twitter:title', $s['title']);
    $meta('name', 'twitter:description', $s['desc']);
    $meta('name', 'twitter:image', $img['url']);
    $meta('name', 'twitter:image:alt', $img['alt']);
    if ($s['type'] === 'article') {
        $meta('name', 'twitter:label1', 'Tác giả');
        $meta('name', 'twitter:data1', $s['author']['name'] ?? '');
        $meta('name', 'twitter:label2', 'Thời gian đọc');
        $meta('name', 'twitter:data2', $s['minutes'] . ' phút');
    }
}

function utdc_seo_queued(): array
{
    $nodes = array();
    foreach (utdc_jsonld() as $item) {
        foreach (isset($item['@graph']) ? (array) $item['@graph'] : array($item) as $node) {
            unset($node['@context']);
            $nodes[] = $node;
        }
    }
    return $nodes;
}

function utdc_seo_graph(): array
{
    $s = utdc_seo();
    $home = home_url('/');
    $page_url = $s['url'] ?: home_url(add_query_arg(array()));
    $id = fn (string $frag) => $page_url . '#' . $frag;
    $name = get_bloginfo('name');
    $logo = get_stylesheet_directory_uri() . '/assets/img/favicon-512.png';
    $org = array('@type' => 'Organization', '@id' => $home . '#organization', 'name' => $name, 'url' => $home,
        'logo' => array('@type' => 'ImageObject', '@id' => $home . '#logo', 'url' => $logo, 'contentUrl' => $logo, 'width' => 512, 'height' => 512, 'caption' => $name));
    if ($social = array_values(function_exists('utdc_socials') ? utdc_socials() : array())) {
        $org['sameAs'] = $social;
    }
    if ($contact = get_page_by_path('lien-he')) {
        $org['contactPoint'] = array('@type' => 'ContactPoint', 'contactType' => 'customer support', 'url' => get_permalink($contact), 'email' => utdc_contact_email(), 'availableLanguage' => 'vi');
    }
    $graph = array(
        $org,
        array('@type' => 'WebSite', '@id' => $home . '#website', 'url' => $home, 'name' => $name, 'inLanguage' => 'vi', 'publisher' => array('@id' => $home . '#organization'),
            'potentialAction' => array('@type' => 'SearchAction', 'target' => array('@type' => 'EntryPoint', 'urlTemplate' => $home . '?s={search_term_string}'), 'query-input' => 'required name=search_term_string')),
        array('@type' => 'ImageObject', '@id' => $id('primaryimage'), 'url' => $s['image']['url'], 'contentUrl' => $s['image']['url'], 'width' => (int) $s['image']['width'], 'height' => (int) $s['image']['height'], 'caption' => $s['image']['alt'], 'inLanguage' => 'vi'),
    );
    $webpage = array('@type' => $s['page'], '@id' => $id('webpage'), 'url' => $page_url, 'name' => $s['title'], 'isPartOf' => array('@id' => $home . '#website'),
        'primaryImageOfPage' => array('@id' => $id('primaryimage')), 'inLanguage' => 'vi');
    if ($s['desc'] !== '') {
        $webpage['description'] = $s['desc'];
    }
    if ($s['published'] !== '') {
        $webpage += array('datePublished' => $s['published'], 'dateModified' => $s['modified']);
    }
    if (utdc_view() === 'home') {
        $webpage['about'] = array('@id' => $home . '#organization');
    }
    $extra = array();
    foreach (utdc_seo_queued() as $node) {
        $type = $node['@type'] ?? '';
        if (in_array($type, array('Organization', 'WebSite'), true)) {
            continue;
        }
        if ($type === 'BreadcrumbList') {
            $node['@id'] = $id('breadcrumb');
            $webpage['breadcrumb'] = array('@id' => $id('breadcrumb'));
        }
        $extra[] = $node;
    }
    $graph[] = $webpage;
    if ($s['article'] !== '') {
        $post = get_queried_object();
        $article = array('@type' => $s['article'], '@id' => $id('article'), 'headline' => wp_strip_all_tags(get_the_title($post)), 'description' => $s['desc'],
            'image' => array('@id' => $id('primaryimage')), 'datePublished' => $s['published'], 'dateModified' => $s['modified'],
            'author' => array('@type' => 'Person', 'name' => $s['author']['name'], 'url' => $s['author']['url']),
            'publisher' => array('@id' => $home . '#organization'), 'isPartOf' => array('@id' => $id('webpage')), 'mainEntityOfPage' => array('@id' => $id('webpage')),
            'articleSection' => $s['section'], 'keywords' => implode(', ', $s['tags']), 'inLanguage' => 'vi',
            'wordCount' => count(preg_split('/\s+/u', wp_strip_all_tags($post->post_content), -1, PREG_SPLIT_NO_EMPTY)));
        if ($event = utdc_seo_match_event((int) $post->ID)) {
            $article['about'] = $event;
        }
        $graph[] = array_filter($article, fn ($v) => $v !== '' && $v !== array());
    }
    return array_merge($graph, $extra, utdc_seo_faq());
}

function utdc_seo_match_event(int $post_id): ?array
{
    $pd = function_exists('utdc_post_match_ref') && utdc_post_match_ref($post_id) ? utdc_post_match($post_id) : null;
    if (!$pd) {
        return null;
    }
    $m = $pd['match'];
    return array('@type' => 'SportsEvent', 'name' => $m['home']['name'] . ' vs ' . $m['away']['name'], 'sport' => 'Soccer',
        'startDate' => wp_date(DATE_ATOM, $m['ts'], new DateTimeZone(UTDC_TZ)), 'url' => utdc_match_url($m),
        'homeTeam' => array('@type' => 'SportsTeam', 'name' => $m['home']['name']), 'awayTeam' => array('@type' => 'SportsTeam', 'name' => $m['away']['name']));
}

function utdc_seo_faq(): array
{
    if (!is_singular()) {
        return array();
    }
    $content = (string) get_post_field('post_content', get_queried_object_id());
    if (utdc_seo_plugin() !== '' && preg_match('/rank-math-faq|schema-faq|aioseo-faq|wp:yoast/', $content)) {
        return array();
    }
    $faq = utdc_post_faq(do_shortcode($content), is_page(utdc_faq_page()));
    return $faq ? array(array('@type' => 'FAQPage', '@id' => get_permalink() . '#faq', 'mainEntity' => array_map(fn ($qa) => array(
        '@type' => 'Question', 'name' => $qa[0], 'acceptedAnswer' => array('@type' => 'Answer', 'text' => $qa[1]),
    ), $faq))) : array();
}

add_action('wp_footer', function () {
    if (is_404()) {
        return;
    }
    if (utdc_seo_owned()) {
        $graph = utdc_seo_graph();
    } else {
        $graph = utdc_seo_faq();
    }
    if ($graph) {
        echo '<script type="application/ld+json">' . wp_json_encode(array('@context' => 'https://schema.org', '@graph' => array_values($graph)), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) . '</script>' . "\n";
    }
}, 50);

function utdc_seo_image_array(): array
{
    $img = utdc_seo()['image'];
    return array('url' => $img['url'], 'width' => (int) $img['width'], 'height' => (int) $img['height'], 'alt' => $img['alt'], 'type' => $img['mime']);
}

add_action('wp', function () {
    if (utdc_seo_owned() || is_404()) {
        return;
    }
    $plugin = utdc_seo_plugin();
    $desc = fn ($value) => trim((string) $value) !== '' ? $value : utdc_seo()['desc'];
    if ($plugin === 'seo-by-rank-math') {
        add_filter('rank_math/frontend/description', $desc, 99);
        foreach (array('facebook', 'twitter') as $network) {
            add_filter('rank_math/opengraph/' . $network . '/image_array', fn ($a) => is_array($a) && !empty($a['url']) ? $a : utdc_seo_image_array(), 99);
        }
    } elseif (str_starts_with($plugin, 'wordpress-seo')) {
        foreach (array('wpseo_metadesc', 'wpseo_opengraph_desc', 'wpseo_twitter_description') as $hook) {
            add_filter($hook, $desc, 99);
        }
        add_action('wpseo_add_opengraph_additional_images', function ($images) {
            if (is_object($images) && method_exists($images, 'has_images') && !$images->has_images()) {
                $images->add_image(utdc_seo_image_array());
            }
        }, 99);
    }
}, 99);

add_filter('rank_math/metabox/post/values', function ($values) {
    if (get_post_type() === 'post' && apply_filters('utdc_post_toc', true)) {
        $values['assessor']['hasTOCPlugin'] = array('theme' => 'Mục lục tự động của theme');
    }
    return $values;
});
