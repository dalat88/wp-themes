<?php
defined('ABSPATH') || exit;

const MD_MEMBER_OPTION = 'md_member';

const MD_MEMBER_DEFAULTS = array(
    'register' => 1,
    'comments' => 1,
    'members_only' => 1,
    'hold' => 1,
    'chat' => 1,
);

function md_member_on(string $key): bool
{
    $saved = get_option(MD_MEMBER_OPTION, array());
    return (bool) ((is_array($saved) ? $saved : array()) + MD_MEMBER_DEFAULTS)[$key];
}

add_filter('pre_option_users_can_register', fn ($v) => md_is_active() ? (md_member_on('register') ? '1' : '0') : $v);
add_filter('pre_option_comment_registration', fn ($v) => md_is_active() ? (md_member_on('members_only') ? '1' : '0') : $v);
add_filter('pre_option_comment_previously_approved', fn ($v) => md_is_active() ? (md_member_on('hold') ? '1' : '0') : $v);
add_filter('pre_option_default_role', fn ($v) => md_is_active() ? 'subscriber' : $v);
add_filter('comments_open', fn ($open, $id) => get_post_type($id) === 'post' ? md_member_on('comments') : $open, 10, 2);

function md_member_look(string $key): string
{
    static $look = null;
    $look ??= (array) apply_filters('md_member_look', (MD_SITE['member'] ?? array()) + array(
        'brand' => '#0a7d3b',
        'header' => '#10231a',
        'accent' => '#ffc928',
        'text' => '#101a14',
        'logo_text' => MD_SITE['brand'],
        'logo_hi' => '',
        'logo' => '',
        'logo_file' => 'img/logo.webp',
    ));
    return (string) ($look[$key] ?? '');
}

function md_member_input(string $key, string $method = 'GET'): string
{
    $src = $method === 'POST' ? $_POST : $_GET;
    $v = $src[$key] ?? '';
    return is_scalar($v) ? (string) wp_unslash($v) : '';
}

function md_member_asset(string $path): string
{
    return md_theme_file_url('assets/' . $path);
}

function md_member_dir(string $sub): string
{
    $dir = WP_CONTENT_DIR . '/' . $sub;
    if (!is_dir($dir) && wp_mkdir_p($dir)) {
        @file_put_contents($dir . '/index.html', '');
    }
    return $dir;
}

add_action('wp_enqueue_scripts', function () {
    wp_register_script('md-member', md_member_asset('js/member.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
    wp_localize_script('md-member', 'MD_MEMBER', mdc_chat_config());
}, 5);

add_action('wp_enqueue_scripts', function () {
    $talk = is_singular('post') && (comments_open() || get_comments_number());
    if ($talk) {
        wp_enqueue_script('comment-reply');
    }
    if ($talk || apply_filters('md_member_page', false)) {
        wp_enqueue_style('md-member', md_member_asset('css/member.css'), array(), null);
    }
}, 30);

function md_member_face(int $user_id, string $name, int $size): string
{
    $av = $user_id ? mdc_avatar($user_id) : array();
    return !empty($av['a'])
        ? '<img src="' . esc_url($av['a']) . '" alt="' . esc_attr('Ảnh đại diện ' . $name) . '" width="' . $size . '" height="' . $size . '">'
        : esc_html($av['e'] ?? mb_strtoupper(mb_substr(trim($name) ?: '?', 0, 1)));
}

function md_member_button(): string
{
    if (!is_user_logged_in()) {
        $query = (string) wp_parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_QUERY);
        $here = home_url(remove_query_arg('redirect_to', md_request_path() . ($query === '' ? '' : '?' . wp_unslash($query))));
        return '<a class="md-logon" href="' . esc_url(wp_login_url($here)) . '"><svg class="md-tinyicon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg><span>Đăng nhập</span></a>';
    }
    $me = wp_get_current_user();
    $name = $me->display_name ?: $me->user_login;
    return '<a class="md-individual" href="' . esc_url(mdc_account_url()) . '" title="Tài khoản của tôi"><span class="md-individual-headshot" aria-hidden="true">' . md_member_face((int) $me->ID, $name, 32) . '</span><span class="md-individual-called">' . esc_html($name) . '</span></a>';
}

function md_comment(WP_Comment $comment, array $args, int $depth): void
{
    $id = (int) $comment->comment_ID;
    ?>
    <li id="comment-<?php echo $id; ?>" <?php comment_class('md-thought', $comment); ?>>
        <article class="md-thought-middle">
            <span class="md-thought-portraitimg" aria-hidden="true"><?php echo md_member_face((int) $comment->user_id, (string) get_comment_author($comment), 36); ?></span>
            <div>
                <p class="md-thought-data"><b><?php echo esc_html(get_comment_author($comment)); ?></b>
                    <time datetime="<?php echo esc_attr(get_comment_date(DATE_ATOM, $comment)); ?>"><?php echo esc_html(get_comment_date('H:i d/m/Y', $comment)); ?></time></p>
                <?php if ($comment->comment_approved === '0') : ?><p class="md-thought-standby">Bình luận đang chờ duyệt.</p><?php endif; ?>
                <div class="md-thought-prose"><?php comment_text($comment); ?></div>
                <?php comment_reply_link(array_merge($args, array('reply_text' => 'Trả lời', 'depth' => $depth, 'max_depth' => (int) $args['max_depth'], 'before' => '<p class="md-thought-retort">', 'after' => '</p>')), $comment); ?>
            </div>
        </article>
    <?php
}
