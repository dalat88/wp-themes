<?php
defined('ABSPATH') || exit;

const BDL_MEMBER_OPTION = 'bdl_member';

const BDL_MEMBER_DEFAULTS = array(
    'register' => 1,
    'comments' => 1,
    'members_only' => 1,
    'hold' => 1,
    'chat' => 1,
);

function bdl_member_on(string $key): bool
{
    $saved = get_option(BDL_MEMBER_OPTION, array());
    return (bool) ((is_array($saved) ? $saved : array()) + BDL_MEMBER_DEFAULTS)[$key];
}

add_filter('pre_option_users_can_register', fn ($v) => bdl_is_active() ? (bdl_member_on('register') ? '1' : '0') : $v);
add_filter('pre_option_comment_registration', fn ($v) => bdl_is_active() ? (bdl_member_on('members_only') ? '1' : '0') : $v);
add_filter('pre_option_comment_previously_approved', fn ($v) => bdl_is_active() ? (bdl_member_on('hold') ? '1' : '0') : $v);
add_filter('pre_option_default_role', fn ($v) => bdl_is_active() ? 'subscriber' : $v);
add_filter('comments_open', fn ($open, $id) => get_post_type($id) === 'post' ? bdl_member_on('comments') : $open, 10, 2);

function bdl_member_look(string $key): string
{
    static $look = null;
    $look ??= (array) apply_filters('bdl_member_look', (BDL_SITE['member'] ?? array()) + array(
        'brand' => '#0a7d3b',
        'header' => '#10231a',
        'accent' => '#ffc928',
        'text' => '#101a14',
        'logo_text' => BDL_SITE['brand'],
        'logo_hi' => '',
        'logo' => '',
        'logo_file' => 'img/logo.webp',
    ));
    return (string) ($look[$key] ?? '');
}

function bdl_member_input(string $key, string $method = 'GET'): string
{
    $src = $method === 'POST' ? $_POST : $_GET;
    $v = $src[$key] ?? '';
    return is_scalar($v) ? (string) wp_unslash($v) : '';
}

function bdl_member_asset(string $path): string
{
    return bdl_theme_file_url('assets/' . $path);
}

function bdl_member_dir(string $sub): string
{
    $dir = WP_CONTENT_DIR . '/' . $sub;
    if (!is_dir($dir) && wp_mkdir_p($dir)) {
        @file_put_contents($dir . '/index.html', '');
    }
    return $dir;
}

add_action('wp_enqueue_scripts', function () {
    wp_register_script('bdl-member', bdl_member_asset('js/member.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
    wp_localize_script('bdl-member', 'BDL_MEMBER', bdlc_chat_config());
}, 5);

add_action('wp_enqueue_scripts', function () {
    $talk = is_singular('post') && (comments_open() || get_comments_number());
    if ($talk) {
        wp_enqueue_script('comment-reply');
    }
    if ($talk || apply_filters('bdl_member_page', false)) {
        wp_enqueue_style('bdl-member', bdl_member_asset('css/member.css'), array(), null);
    }
}, 30);

function bdl_member_face(int $user_id, string $name, int $size): string
{
    $av = $user_id ? bdlc_avatar($user_id) : array();
    return !empty($av['a'])
        ? '<img src="' . esc_url($av['a']) . '" alt="' . esc_attr('Ảnh đại diện ' . $name) . '" width="' . $size . '" height="' . $size . '">'
        : esc_html($av['e'] ?? mb_strtoupper(mb_substr(trim($name) ?: '?', 0, 1)));
}

function bdl_member_button(): string
{
    if (!is_user_logged_in()) {
        $query = (string) wp_parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_QUERY);
        $here = home_url(remove_query_arg('redirect_to', bdl_request_path() . ($query === '' ? '' : '?' . wp_unslash($query))));
        return '<a class="bdl-checkin" href="' . esc_url(wp_login_url($here)) . '"><svg class="bdl-tinyicon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg><span>Đăng nhập</span></a>';
    }
    $me = wp_get_current_user();
    $name = $me->display_name ?: $me->user_login;
    return '<a class="bdl-account" href="' . esc_url(bdlc_account_url()) . '" title="Tài khoản của tôi"><span class="bdl-account-userpic" aria-hidden="true">' . bdl_member_face((int) $me->ID, $name, 32) . '</span><span class="bdl-account-called">' . esc_html($name) . '</span></a>';
}

function bdl_comment(WP_Comment $comment, array $args, int $depth): void
{
    $id = (int) $comment->comment_ID;
    ?>
    <li id="comment-<?php echo $id; ?>" <?php comment_class('bdl-opinion', $comment); ?>>
        <article class="bdl-opinion-inner">
            <span class="bdl-opinion-avapic" aria-hidden="true"><?php echo bdl_member_face((int) $comment->user_id, (string) get_comment_author($comment), 36); ?></span>
            <div>
                <p class="bdl-opinion-detail"><b><?php echo esc_html(get_comment_author($comment)); ?></b>
                    <time datetime="<?php echo esc_attr(get_comment_date(DATE_ATOM, $comment)); ?>"><?php echo esc_html(get_comment_date('H:i d/m/Y', $comment)); ?></time></p>
                <?php if ($comment->comment_approved === '0') : ?><p class="bdl-opinion-delaying">Bình luận đang chờ duyệt.</p><?php endif; ?>
                <div class="bdl-opinion-words"><?php comment_text($comment); ?></div>
                <?php comment_reply_link(array_merge($args, array('reply_text' => 'Trả lời', 'depth' => $depth, 'max_depth' => (int) $args['max_depth'], 'before' => '<p class="bdl-opinion-response">', 'after' => '</p>')), $comment); ?>
            </div>
        </article>
    <?php
}
