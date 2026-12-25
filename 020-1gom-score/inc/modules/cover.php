<?php
defined('ABSPATH') || exit;

const GOSC_PIMG_W = 1200;
const GOSC_PIMG_H = 675;
const GOSC_PIMG_K = 2;

function gosc_cover_look(string $key): string
{
    static $look = null;
    $look ??= (array) apply_filters('gosc_cover_look', GOSC_SITE['cover'] ?? array());
    return (string) ($look[$key] ?? '');
}

function gosc_pimg_fonts(): ?array
{
    $names = GOSC_SITE['cover_fonts'] ?? array('BeVietnamPro-ExtraBold.ttf', 'BeVietnamPro-SemiBold.ttf');
    $bold = get_stylesheet_directory() . '/assets/fonts/' . $names[0];
    $semi = get_stylesheet_directory() . '/assets/fonts/' . $names[1];
    return function_exists('imagettftext') && is_file($bold) && is_file($semi) ? array($bold, $semi) : null;
}

function gosc_pimg_rgb(GdImage $im, int $r, int $g, int $b, int $a = 0): int
{
    return (int) imagecolorallocatealpha($im, $r, $g, $b, $a);
}

function gosc_pimg_hex(string $key, float $dark = 0): array
{
    $hex = ltrim((string) gosc_cover_look($key), '#');
    $c = array_map('hexdec', str_split(strlen($hex) === 3 ? preg_replace('/(.)/', '$1$1', $hex) : $hex, 2));
    return array_map(fn ($v) => (int) round($v * (1 - $dark)), array_pad($c, 3, 0));
}

function gosc_pimg_pal(GdImage $im, string $key, int $alpha = 0, float $dark = 0): int
{
    [$r, $g, $b] = gosc_pimg_hex($key, $dark);
    return gosc_pimg_rgb($im, $r, $g, $b, $alpha);
}

function gosc_pimg_accent(): string
{
    $light = fn (string $key) => array_sum(array_map(fn ($v, $w) => ($v / 255) ** 2.2 * $w, gosc_pimg_hex($key), array(.2126, .7152, .0722))) + .05;
    $ratio = $light('accent') / $light('header');
    return max($ratio, 1 / $ratio) < 3 ? 'bright' : 'accent';
}

function gosc_pimg_canvas(bool $full = true): GdImage
{
    $k = GOSC_PIMG_K;
    $W = GOSC_PIMG_W * $k;
    $H = GOSC_PIMG_H * $k;
    $im = imagecreatetruecolor($W, $H);
    imagealphablending($im, true);
    imageantialias($im, true);
    [$hr, $hg, $hb] = gosc_pimg_hex('header');
    for ($y = 0; $y < $H; $y++) {
        $t = 1.2 - .75 * ($y / $H);
        imageline($im, 0, $y, $W, $y, gosc_pimg_rgb($im, (int) min(255, $hr * $t), (int) min(255, $hg * $t), (int) min(255, $hb * $t)));
    }
    foreach (array(array(0, 0, 2000, gosc_pimg_hex('bright')), array($W, $H, 1600, gosc_pimg_hex('accent'))) as [$cx, $cy, $r, $c]) {
        for ($i = 0; $i < 40; $i++) {
            $d = (int) ($r * (1 - $i / 40));
            imagefilledellipse($im, $cx, $cy, $d, $d, gosc_pimg_rgb($im, $c[0], $c[1], $c[2], 126));
        }
    }
    $line = gosc_pimg_rgb($im, 255, 255, 255, 112);
    imagesetthickness($im, 4);
    $mid = (int) ($H * .5);
    if ($full) {
        imageline($im, (int) ($W / 2), 0, (int) ($W / 2), $H, $line);
        imageellipse($im, (int) ($W / 2), $mid, 560, 560, $line);
        imagerectangle($im, -10, $mid - 400, 330, $mid + 400, $line);
    } else {
        imageline($im, (int) ($W * .56), 0, (int) ($W * .56), $H, $line);
        imageellipse($im, (int) ($W * .56), $mid, 560, 560, $line);
    }
    imagerectangle($im, $W - 330, $mid - 400, $W + 10, $mid + 400, $line);
    return $im;
}

function gosc_pimg_text(GdImage $im, string $s, string $font, float $size, int $cx, int $base, int $color, int $maxw = 0): int
{
    $k = GOSC_PIMG_K;
    $size *= $k;
    do {
        $b = imagettfbbox($size, 0, $font, $s);
        $w = $b[2] - $b[0];
        if (!$maxw || $w <= $maxw * $k || $size < 14 * $k) {
            break;
        }
        $size -= 2 * $k;
    } while (true);
    $x = $cx < 0 ? -$cx - $b[0] : (int) ($cx - $w / 2 - $b[0]);
    imagettftext($im, $size, 0, $x, $base, $color, $font, $s);
    return $w;
}

function gosc_pimg_pill(GdImage $im, int $cx, int $cy, int $w, int $h, int $color): void
{
    $r = (int) ($h / 2);
    imagefilledrectangle($im, (int) ($cx - $w / 2 + $r), $cy - $r, (int) ($cx + $w / 2 - $r), $cy + $r, $color);
    imagefilledellipse($im, (int) ($cx - $w / 2 + $r), $cy, $h, $h, $color);
    imagefilledellipse($im, (int) ($cx + $w / 2 - $r), $cy, $h, $h, $color);
}

function gosc_pimg_fetch(array $urls): void
{
    $urls = array_values(array_filter($urls, fn ($url) => str_starts_with($url, 'http') && !isset($GLOBALS['gosc_pimg_files'][$url])));
    if (!$urls) {
        return;
    }
    _wp_http_get_object();
    $GLOBALS['gosc_pimg_files'] = array_slice($GLOBALS['gosc_pimg_files'] ?? array(), -40, null, true);
    try {
        $all = \WpOrg\Requests\Requests::request_multiple(array_map(fn ($url) => array('url' => $url), $urls), array('timeout' => 10, 'verify' => ABSPATH . WPINC . '/certificates/ca-bundle.crt'));
    } catch (\Throwable $e) {
        return;
    }
    foreach ($all as $i => $response) {
        if ($response instanceof \WpOrg\Requests\Response && (int) $response->status_code === 200) {
            $GLOBALS['gosc_pimg_files'][$urls[$i]] = (string) $response->body;
        }
    }
}

function gosc_pimg_load(string $src): ?GdImage
{
    if (is_file($src)) {
        $body = (string) file_get_contents($src);
    } elseif (isset($GLOBALS['gosc_pimg_files'][$src])) {
        $body = $GLOBALS['gosc_pimg_files'][$src];
    } else {
        $res = wp_remote_get($src, array('timeout' => 10));
        $body = is_wp_error($res) || wp_remote_retrieve_response_code($res) !== 200 ? '' : wp_remote_retrieve_body($res);
    }
    $img = $body !== '' ? @imagecreatefromstring($body) : false;
    if (!$img) {
        return null;
    }
    if (!imageistruecolor($img)) {
        imagepalettetotruecolor($img);
    }
    imagealphablending($img, true);
    imagesavealpha($img, true);
    return $img;
}

function gosc_pimg_plate(GdImage $im, int $cx, int $cy, int $d, int $ring, ?GdImage $logo, float $fill = .6): void
{
    $k = GOSC_PIMG_K;
    imagefilledellipse($im, $cx, $cy + 10 * $k, ($d - 4) * $k, ($d - 4) * $k, gosc_pimg_rgb($im, 0, 0, 0, 90));
    imagefilledellipse($im, $cx, $cy, $d * $k, $d * $k, $ring);
    imagefilledellipse($im, $cx, $cy, ($d - 16) * $k, ($d - 16) * $k, gosc_pimg_rgb($im, 255, 255, 255));
    if ($logo) {
        $sw = imagesx($logo);
        $sh = imagesy($logo);
        $box = $d * $fill * $k;
        $f = min($box / $sw, $box / $sh);
        imagecopyresampled($im, $logo, (int) ($cx - $sw * $f / 2), (int) ($cy - $sh * $f / 2), 0, 0, (int) ($sw * $f), (int) ($sh * $f), $sw, $sh);
    }
}

function gosc_pimg_brand(GdImage $im, string $tag): void
{
    [$bold, $semi] = gosc_pimg_fonts();
    $k = GOSC_PIMG_K;
    $W = GOSC_PIMG_W * $k;
    $H = GOSC_PIMG_H * $k;
    imagefilledrectangle($im, 0, $H - 82 * $k, $W, $H, gosc_pimg_pal($im, 'header', 30, .7));
    imagefilledrectangle($im, 0, $H - 82 * $k, $W, $H - 80 * $k, gosc_pimg_pal($im, 'bright', 60));
    $x = 60 * $k;
    $logo = function_exists('imagecreatefromwebp') ? @imagecreatefromwebp(get_stylesheet_directory() . '/assets/img/logo.webp') : false;
    if ($logo) {
        $high = 60 * $k;
        $wide = (int) round(imagesx($logo) * $high / imagesy($logo));
        imagecopyresampled($im, $logo, $x, $H - 71 * $k, 0, 0, $wide, $high, imagesx($logo), imagesy($logo));
    } else {
        imagettftext($im, 30 * $k, 0, $x, $H - 28 * $k, gosc_pimg_rgb($im, 255, 255, 255), $bold, mb_strtoupper(GOSC_SITE['brand']));
    }
    $tb = imagettfbbox(17 * $k, 0, $semi, $tag);
    imagettftext($im, 17 * $k, 0, $W - 60 * $k - ($tb[2] - $tb[0]), $H - 32 * $k, gosc_pimg_rgb($im, 215, 228, 222), $semi, $tag);
}

function gosc_pimg_jpeg(GdImage $im): string
{
    $out = imagecreatetruecolor(GOSC_PIMG_W, GOSC_PIMG_H);
    imagecopyresampled($out, $im, 0, 0, 0, 0, GOSC_PIMG_W, GOSC_PIMG_H, imagesx($im), imagesy($im));
    ob_start();
    imagejpeg($out, null, 86);
    return (string) ob_get_clean();
}

function gosc_cover_match_bytes(array $m): ?string
{
    $fonts = gosc_pimg_fonts();
    if (!$fonts) {
        return null;
    }
    [$bold, $semi] = $fonts;
    $k = GOSC_PIMG_K;
    $W = GOSC_PIMG_W * $k;
    $im = gosc_pimg_canvas();
    $white = gosc_pimg_rgb($im, 255, 255, 255);
    $gold = gosc_pimg_pal($im, gosc_pimg_accent());
    $dark = gosc_pimg_pal($im, 'header', 0, .5);

    $label = mb_strtoupper($m['kind']) . ' BÓNG ĐÁ';
    $b = imagettfbbox(19 * $k, 0, $bold, $label);
    gosc_pimg_pill($im, (int) ($W / 2), 92 * $k, $b[2] - $b[0] + 64 * $k, 50 * $k, $gold);
    gosc_pimg_text($im, $label, $bold, 19, (int) ($W / 2), 102 * $k, $dark);
    gosc_pimg_text($im, mb_strtoupper($m['league']), $semi, 22, (int) ($W / 2), 168 * $k, gosc_pimg_rgb($im, 215, 228, 222), 900);

    gosc_pimg_fetch(array($m['home']['crest'], $m['away']['crest']));
    foreach (array('home' => .25, 'away' => .75) as $side => $fx) {
        $cx = (int) ($W * $fx);
        $crest = gosc_pimg_load($m[$side]['crest']);
        gosc_pimg_plate($im, $cx, 330 * $k, 256, $side === 'home' ? gosc_pimg_pal($im, 'bright') : $gold, $crest);
        if (!$crest) {
            gosc_pimg_text($im, mb_strtoupper(mb_substr($m[$side]['name'], 0, 1)), $bold, 80, $cx, 360 * $k, $dark);
        }
        gosc_pimg_text($im, $m[$side]['name'], $bold, 34, $cx, 520 * $k, $white, 400);
    }

    gosc_pimg_text($im, 'VS', $bold, 58, (int) ($W / 2), 300 * $k, $gold);
    gosc_pimg_text($im, $m['time'], $bold, 48, (int) ($W / 2), 390 * $k, $white);
    $date = $m['date'];
    $b = imagettfbbox(18 * $k, 0, $semi, $date);
    gosc_pimg_pill($im, (int) ($W / 2), 436 * $k, $b[2] - $b[0] + 44 * $k, 44 * $k, gosc_pimg_rgb($im, 38, 66, 52));
    gosc_pimg_text($im, $date, $semi, 18, (int) ($W / 2), 445 * $k, $white);

    gosc_pimg_brand($im, gosc_cover_look('match_tag') ?: 'Phong độ · Đối đầu · Tỷ lệ kèo · Dự đoán tỷ số');
    return gosc_pimg_jpeg($im);
}

function gosc_pimg_wrap(string $s, string $font, float &$size, int $maxw, int $lines): array
{
    $words = preg_split('/\s+/u', trim($s)) ?: array();
    while (true) {
        $out = array('');
        foreach ($words as $w) {
            $try = ltrim(end($out) . ' ' . $w);
            $b = imagettfbbox($size, 0, $font, $try);
            if ($b[2] - $b[0] > $maxw && end($out) !== '') {
                $out[] = $w;
            } else {
                $out[count($out) - 1] = $try;
            }
        }
        if (count($out) <= $lines || $size < 30) {
            return $out;
        }
        $size -= 4;
    }
}

function gosc_cover_image_bytes(string $title, string $label, string $sub, string $logo = '', array $badge = array()): ?string
{
    $fonts = gosc_pimg_fonts();
    if (!$fonts) {
        return null;
    }
    [$bold, $semi] = $fonts;
    $k = GOSC_PIMG_K;
    $W = GOSC_PIMG_W * $k;
    $im = gosc_pimg_canvas(false);
    $white = gosc_pimg_rgb($im, 255, 255, 255);
    $gold = gosc_pimg_pal($im, gosc_pimg_accent());
    $x = 70 * $k;

    $label = mb_strtoupper($label);
    $b = imagettfbbox(17 * $k, 0, $bold, $label);
    $pw = $b[2] - $b[0] + 52 * $k;
    gosc_pimg_pill($im, (int) ($x + $pw / 2), 110 * $k, $pw, 46 * $k, $gold);
    gosc_pimg_text($im, $label, $bold, 17, (int) ($x + $pw / 2), 119 * $k, gosc_pimg_pal($im, 'header', 0, .5));

    $size = 56.0 * $k;
    $lines = gosc_pimg_wrap($title, $bold, $size, 640 * $k, 3);
    $lh = (int) ($size * 1.36);
    $y = (int) (190 * $k + $size);
    if (count($lines) < 3) {
        $y += (int) ($lh * (3 - count($lines)) / 2);
    }
    foreach ($lines as $line) {
        imagettftext($im, $size, 0, $x, $y, $white, $bold, $line);
        $y += $lh;
    }
    imagefilledrectangle($im, $x, $y - $lh + (int) (26 * $k), $x + 96 * $k, $y - $lh + (int) (34 * $k), $gold);
    if ($sub !== '') {
        gosc_pimg_text($im, $sub, $semi, 22, -$x, $y - $lh + (int) (78 * $k), gosc_pimg_rgb($im, 215, 228, 222), 640);
    }

    if ($badge) {
        $cx = (int) ($W * .79);
        gosc_pimg_plate($im, $cx, 300 * $k, 360, $gold, null);
        $ink = gosc_pimg_pal($im, 'bright', 0, .25);
        gosc_pimg_text($im, $badge[0], $bold, 62, $cx, 290 * $k, $ink, 290);
        gosc_pimg_text($im, $badge[1], $semi, 30, $cx, 352 * $k, gosc_pimg_rgb($im, 40, 40, 40), 280);
        gosc_pimg_brand($im, gosc_cover_look('tag'));
        return gosc_pimg_jpeg($im);
    }
    $img = gosc_pimg_load($logo !== '' ? $logo : get_stylesheet_directory() . '/assets/img/' . 'favicon-512.png');
    gosc_pimg_plate($im, (int) ($W * .79), 300 * $k, 360, $gold, $img, $logo !== '' ? .56 : .74);

    gosc_pimg_brand($im, gosc_cover_look('tag') ?: 'Tỷ số · Lịch thi đấu · Bảng xếp hạng · Tỷ lệ kèo');
    return gosc_pimg_jpeg($im);
}

function gosc_post_cover_bytes(int $post_id): ?string
{
    $title = wp_strip_all_tags((string) get_post_meta($post_id, '_gosc_cover_title', true) ?: get_the_title($post_id));
    if (get_post_type($post_id) === 'page') {
        $face = array('Thông tin', get_bloginfo('name') . ' · Cập nhật ' . get_the_modified_date('m/Y', $post_id), '', array());
    } else {
        $cats = get_the_category($post_id);
        $cat = $cats ? $cats[0]->name : 'Tin tức';
        $face = array((string) get_post_meta($post_id, '_gosc_cover_label', true) ?: $cat, 'Chuyên mục ' . $cat . ' · Cập nhật ' . get_the_date('m/Y', $post_id), '', array());
    }
    [$label, $sub, $logo, $badge] = (array) apply_filters('gosc_cover_face', $face, $post_id);
    return gosc_cover_image_bytes($title, $label, $sub, $logo, $badge);
}

function gosc_pimg_attach(int $post_id, string $bytes, string $name, string $title, string $alt): int
{
    $up = wp_upload_bits(sanitize_title($name) . '.jpg', null, $bytes);
    if (!empty($up['error'])) {
        return 0;
    }
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $desc = (string) get_post_meta($post_id, 'rank_math_description', true) ?: (string) get_post_field('post_excerpt', $post_id);
    $id = wp_insert_attachment(array(
        'post_mime_type' => 'image/jpeg',
        'post_title' => $title,
        'post_excerpt' => $alt,
        'post_content' => wp_strip_all_tags($desc),
        'post_status' => 'inherit',
    ), $up['file'], $post_id);
    if (!$id || is_wp_error($id)) {
        return 0;
    }
    wp_update_attachment_metadata($id, wp_generate_attachment_metadata($id, $up['file']));
    update_post_meta($id, '_wp_attachment_image_alt', $alt);
    set_post_thumbnail($post_id, $id);
    return (int) $id;
}

function gosc_post_auto_image(int $post_id): int
{
    $types = GOSC_SITE['cover']['types'] ?? array('post', 'page');
    if (has_post_thumbnail($post_id) || gosc_is_foreign($post_id) || gosc_is_arriving() || !in_array(get_post_type($post_id), $types, true)) {
        return 0;
    }
    $m = apply_filters('gosc_cover_match', null, $post_id);
    if (is_array($m)) {
        $bytes = gosc_cover_match_bytes($m);
        $teams = $m['home']['name'] . ' vs ' . $m['away']['name'];
        $title = $m['kind'] . ' ' . $teams . ' ' . $m['time'] . ' ' . $m['day'];
        $name = $m['kind'] . '-' . $teams . '-' . str_replace('/', '-', $m['day']);
    } else {
        $bytes = gosc_post_cover_bytes($post_id);
        $title = wp_strip_all_tags(get_the_title($post_id));
        $name = (string) get_post_field('post_name', $post_id) ?: $title;
    }
    return $bytes ? gosc_pimg_attach($post_id, $bytes, $name, $title, $title) : 0;
}

add_filter('gosc_draw_picture', fn ($id, $post_id) => $id ?: gosc_post_auto_image($post_id), 10, 2);

add_action('wp_after_insert_post', function (int $post_id, WP_Post $post) {
    if (gosc_is_arriving() || apply_filters('gosc_picture_later', false) || has_post_thumbnail($post_id) || !in_array($post->post_type, array('post', 'page'), true) || !in_array($post->post_status, array('publish', 'future'), true)
        || wp_is_post_revision($post_id) || (defined('WP_IMPORTING') && WP_IMPORTING)) {
        return;
    }
    apply_filters('gosc_draw_picture', 0, $post_id);
}, 20, 2);

add_action('import_end', function () {
    $ids = get_posts(array(
        'post_type' => array('post', 'page'),
        'post_status' => array('publish', 'future'),
        'numberposts' => 100,
        'fields' => 'ids',
        'meta_query' => array(array('key' => '_thumbnail_id', 'compare' => 'NOT EXISTS')),
    ));
    foreach ($ids as $id) {
        gosc_post_auto_image((int) $id);
    }
});

