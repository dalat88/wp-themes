<?php
defined('ABSPATH') || exit;

const BDTN_MAIL_OPTION = 'bdtn_mail';
const BDTN_MAIL_DEFAULTS = array('host' => '', 'port' => 587, 'secure' => 'tls', 'user' => '', 'pass' => '', 'from' => '', 'from_name' => '');

function bdtn_mail_cfg(): array
{
    $c = array_merge(BDTN_MAIL_DEFAULTS, array_intersect_key((array) get_option(BDTN_MAIL_OPTION, array()), BDTN_MAIL_DEFAULTS));
    foreach (array_keys(BDTN_MAIL_DEFAULTS) as $k) {
        if (defined('BDTN_SMTP_' . strtoupper($k))) {
            $c[$k] = constant('BDTN_SMTP_' . strtoupper($k));
        }
    }
    return $c;
}

function bdtn_mail_locked(): bool
{
    return defined('BDTN_SMTP_HOST');
}

function bdtn_mail_plugin(): string
{
    if (defined('WPMS_PLUGIN_VER')) {
        return 'WP Mail SMTP';
    }
    if (defined('FLUENTMAIL_PLUGIN_VERSION') || defined('FLUENTMAIL')) {
        return 'FluentSMTP';
    }
    if (defined('POST_SMTP_VER')) {
        return 'Post SMTP';
    }
    if (class_exists('EasyWPSMTP') || defined('EasyWPSMTP_PLUGIN_VERSION')) {
        return 'Easy WP SMTP';
    }
    if (defined('LITESPEED_V') && get_option('litespeed.conf.mail-enable')) {
        return 'LiteSpeed';
    }
    try {
        $file = (new ReflectionFunction('wp_mail'))->getFileName();
        if ($file && !str_ends_with(wp_normalize_path($file), 'wp-includes/pluggable.php')) {
            return 'plugin ' . basename(dirname($file));
        }
    } catch (ReflectionException $e) {
        return '';
    }
    return '';
}

function bdtn_mail_route(): array
{
    if (($p = bdtn_mail_plugin()) !== '') {
        return array('ok', 'Plugin ' . $p . ' đang gửi mail (cấu hình SMTP ở plugin đó).');
    }
    $c = bdtn_mail_cfg();
    if ($c['host'] !== '') {
        return array('smtp', 'SMTP của theme: ' . $c['host'] . ':' . (int) $c['port'] . ($c['user'] !== '' ? ' · ' . $c['user'] : ''));
    }
    return array('php', 'Hàm mail() của máy chủ. Muốn thư chắc vào Hộp thư đến thì điền SMTP bên dưới.');
}

function bdtn_mail_from(): string
{
    $c = bdtn_mail_cfg();
    foreach (array($c['from'], $c['host'] !== '' ? $c['user'] : '') as $a) {
        if (is_email($a)) {
            return $a;
        }
    }
    return 'no-reply@' . bdtn_mail_domain();
}

function bdtn_mail_name(): string
{
    return wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES) ?: BDTN_SITE['brand'];
}

function bdtn_mail_domain(): string
{
    return (string) preg_replace('/^www\./', '', (string) wp_parse_url(home_url(), PHP_URL_HOST));
}

add_filter('wp_mail_from_name', fn ($name) => $name === 'WordPress' ? (bdtn_mail_cfg()['from_name'] ?: bdtn_mail_name()) : $name);
add_filter('wp_mail_from', fn ($from) => str_starts_with((string) $from, 'wordpress@') ? bdtn_mail_from() : $from);

add_action('phpmailer_init', function ($m) {
    $c = bdtn_mail_cfg();
    if ($c['host'] !== '' && bdtn_mail_plugin() === '') {
        $m->isSMTP();
        $m->Host = $c['host'];
        $m->Port = (int) $c['port'] ?: 587;
        $m->SMTPSecure = in_array($c['secure'], array('tls', 'ssl'), true) ? $c['secure'] : '';
        $m->SMTPAutoTLS = $c['secure'] !== 'none';
        $m->Timeout = 15;
        if ($c['user'] !== '') {
            $m->SMTPAuth = true;
            $m->Username = $c['user'];
            $m->Password = $c['pass'];
        }
        if (str_starts_with($m->From, 'no-reply@') || $m->From === '') {
            $m->setFrom(bdtn_mail_from(), $m->FromName ?: bdtn_mail_name(), false);
        }
    }
    if ($m->Sender === '' && is_email($m->From)) {
        $m->Sender = $m->From;
    }
    if ($m->ContentType === 'text/html' && $m->AltBody === '') {
        $m->AltBody = bdtn_mail_text($m->Body);
    }
}, 20);

function bdtn_mail_text(string $html): string
{
    $html = preg_replace('~<a\s[^>]*href="([^"]+)"[^>]*>(.*?)</a>~is', '$2: $1', $html);
    $html = preg_replace('~<br\s*/?>|</(p|h1|div|tr|li)>~i', "\n", (string) $html);
    $text = html_entity_decode(wp_strip_all_tags((string) $html, false), ENT_QUOTES, 'UTF-8');
    $text = preg_replace("/[ \t]+/", ' ', $text);
    return trim((string) preg_replace("/\n\s*\n+/", "\n\n", (string) $text));
}

add_action('wp_mail_failed', function ($error) {
    $to = $error->get_error_data()['to'] ?? array();
    update_option('bdtn_mail_error', array('time' => time(), 'msg' => $error->get_error_message(), 'to' => implode(', ', (array) $to)), false);
    error_log('[mail] ' . $error->get_error_message());
});
add_action('wp_mail_succeeded', fn () => update_option('bdtn_mail_ok', time(), false));

function bdtn_mail(string $to, string $subject, string $title, array $rows, string $box = '', array $button = array()): bool
{
    [$head, $accent, $brand, $text] = array_map('bdtn_member_look', array('header', 'accent', 'brand', 'text'));
    $p = fn (string $h) => '<p style="margin:0 0 14px;font-size:15px;line-height:1.6;color:#3a4540">' . $h . '</p>';
    [$name, $hi] = array(mb_strtoupper(bdtn_member_look('logo_text')), mb_strtoupper(bdtn_member_look('logo_hi')));
    $logo = esc_html($name) . (str_contains($name, ' ') ? ' ' : '') . '<span style="color:' . $accent . '">' . esc_html($hi) . '</span>';
    $html = '<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width"></head><body style="margin:0;padding:0;background:#f0f2f1">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f0f2f1;padding:28px 12px"><tr><td align="center">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background:#ffffff;border-radius:16px;overflow:hidden;font-family:Arial,Helvetica,sans-serif">'
        . '<tr><td style="background:' . $head . ';padding:22px 28px;font-size:22px;font-weight:900;letter-spacing:2px;color:#ffffff">' . $logo . '</td></tr>'
        . '<tr><td style="padding:28px">'
        . '<h1 style="margin:0 0 16px;font-size:21px;color:' . $text . '">' . esc_html($title) . '</h1>'
        . implode('', array_map($p, $rows))
        . ($box !== '' ? '<div style="margin:6px 0 18px;padding:16px;border-radius:12px;background:#f5f7f6;border:1px solid #dfe5e2;font-size:15px;line-height:1.7;color:' . $text . '">' . $box . '</div>' : '')
        . ($button ? '<p style="margin:0 0 18px"><a href="' . esc_url($button[1]) . '" style="display:inline-block;padding:13px 22px;border-radius:10px;background:' . $brand . ';color:#ffffff;font-weight:700;text-decoration:none">' . esc_html($button[0]) . '</a></p>' : '')
        . '<p style="margin:18px 0 0;font-size:12.5px;line-height:1.6;color:#7d8782">Bạn nhận email này vì địa chỉ của bạn được dùng trên ' . esc_html(bdtn_mail_name()) . ' (' . esc_html(bdtn_mail_domain()) . '). Nếu không phải bạn, hãy bỏ qua email.</p>'
        . '</td></tr></table></td></tr></table></body></html>';
    return wp_mail($to, $subject, $html, array('Content-Type: text/html; charset=UTF-8'));
}
