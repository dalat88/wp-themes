<?php
defined('ABSPATH') || exit;

const BDBH_MEMBER_OPTION = 'bdbh_member';

const BDBH_MEMBER_DEFAULTS = array(
    'register' => 1,
    'comments' => 1,
    'members_only' => 1,
    'hold' => 1,
    'chat' => 1,
);

function bdbh_member_on(string $key): bool
{
    $saved = get_option(BDBH_MEMBER_OPTION, array());
    return (bool) ((is_array($saved) ? $saved : array()) + BDBH_MEMBER_DEFAULTS)[$key];
}

add_filter('pre_option_users_can_register', fn ($v) => bdbh_is_active() ? (bdbh_member_on('register') ? '1' : '0') : $v);
add_filter('pre_option_comment_registration', fn ($v) => bdbh_is_active() ? (bdbh_member_on('members_only') ? '1' : '0') : $v);
add_filter('pre_option_comment_previously_approved', fn ($v) => bdbh_is_active() ? (bdbh_member_on('hold') ? '1' : '0') : $v);
add_filter('pre_option_default_role', fn ($v) => bdbh_is_active() ? 'subscriber' : $v);
add_filter('comments_open', fn ($open, $id) => get_post_type($id) === 'post' ? bdbh_member_on('comments') : $open, 10, 2);

function bdbh_member_look(string $key): string
{
    static $look = null;
    $look ??= (array) apply_filters('bdbh_member_look', (BDBH_SITE['member'] ?? array()) + array(
        'brand' => '#0a7d3b',
        'header' => '#10231a',
        'accent' => '#ffc928',
        'text' => '#101a14',
        'logo_text' => BDBH_SITE['brand'],
        'logo_hi' => '',
        'logo' => '',
        'logo_file' => 'img/logo.webp',
    ));
    return (string) ($look[$key] ?? '');
}

function bdbh_member_input(string $key, string $method = 'GET'): string
{
    $src = $method === 'POST' ? $_POST : $_GET;
    $v = $src[$key] ?? '';
    return is_scalar($v) ? (string) wp_unslash($v) : '';
}

function bdbh_member_asset(string $path): string
{
    return bdbh_theme_file_url('assets/' . $path);
}

function bdbh_member_dir(string $sub): string
{
    $dir = WP_CONTENT_DIR . '/' . $sub;
    if (!is_dir($dir) && wp_mkdir_p($dir)) {
        @file_put_contents($dir . '/index.html', '');
    }
    return $dir;
}

add_action('wp_enqueue_scripts', function () {
    wp_register_script('bdbh-member', bdbh_member_asset('js/member.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
    wp_localize_script('bdbh-member', 'BDBH_MEMBER', bdbhc_chat_config());
}, 5);

add_action('wp_enqueue_scripts', function () {
    $talk = is_singular('post') && (comments_open() || get_comments_number());
    if ($talk) {
        wp_enqueue_script('comment-reply');
    }
    if ($talk || apply_filters('bdbh_member_page', false)) {
        wp_enqueue_style('bdbh-member', bdbh_member_asset('css/member.css'), array(), null);
    }
}, 30);

function bdbh_member_face(int $user_id, string $name, int $size): string
{
    $av = $user_id ? bdbhc_avatar($user_id) : array();
    return !empty($av['a'])
        ? '<img src="' . esc_url($av['a']) . '" alt="' . esc_attr('Ảnh đại diện ' . $name) . '" width="' . $size . '" height="' . $size . '">'
        : esc_html($av['e'] ?? mb_strtoupper(mb_substr(trim($name) ?: '?', 0, 1)));
}

function bdbh_member_button(): string
{
    if (!is_user_logged_in()) {
        $query = (string) wp_parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_QUERY);
        $here = home_url(remove_query_arg('redirect_to', bdbh_request_path() . ($query === '' ? '' : '?' . wp_unslash($query))));
        return '<a class="bdbh-letin" href="' . esc_url(wp_login_url($here)) . '"><svg class="bdbh-iconbit" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg><span>Đăng nhập</span></a>';
    }
    $me = wp_get_current_user();
    $name = $me->display_name ?: $me->user_login;
    return '<a class="bdbh-visitor" href="' . esc_url(bdbhc_account_url()) . '" title="Tài khoản của tôi"><span class="bdbh-visitor-facepic" aria-hidden="true">' . bdbh_member_face((int) $me->ID, $name, 32) . '</span><span class="bdbh-visitor-moniker">' . esc_html($name) . '</span></a>';
}

function bdbh_comment(WP_Comment $comment, array $args, int $depth): void
{
    $id = (int) $comment->comment_ID;
    ?>
    <li id="comment-<?php echo $id; ?>" <?php comment_class('bdbh-statement', $comment); ?>>
        <article class="bdbh-statement-inner">
            <span class="bdbh-statement-facebox" aria-hidden="true"><?php echo bdbh_member_face((int) $comment->user_id, (string) get_comment_author($comment), 36); ?></span>
            <div>
                <p class="bdbh-statement-data"><b><?php echo esc_html(get_comment_author($comment)); ?></b>
                    <time datetime="<?php echo esc_attr(get_comment_date(DATE_ATOM, $comment)); ?>"><?php echo esc_html(get_comment_date('H:i d/m/Y', $comment)); ?></time></p>
                <?php if ($comment->comment_approved === '0') : ?><p class="bdbh-statement-hold">Bình luận đang chờ duyệt.</p><?php endif; ?>
                <div class="bdbh-statement-phrase"><?php comment_text($comment); ?></div>
                <?php comment_reply_link(array_merge($args, array('reply_text' => 'Trả lời', 'depth' => $depth, 'max_depth' => (int) $args['max_depth'], 'before' => '<p class="bdbh-statement-respond">', 'after' => '</p>')), $comment); ?>
            </div>
        </article>
    <?php
}
