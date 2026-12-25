<?php
defined('ABSPATH') || exit;
if (post_password_required()) {
    return;
}
$ckdd_count = (int) get_comments_number();
?>
<section id="comments" class="ckdd-responses">
    <?php if ($ckdd_count) : ?>
        <h2 class="ckdd-responses-headtext"><?php echo esc_html($ckdd_count . ' bình luận'); ?></h2>
        <ol class="comment-list">
            <?php
            wp_list_comments(array(
                'style' => 'ol',
                'avatar_size' => 36,
                'short_ping' => true,
                'callback' => 'ckdd_comment',
            ));
            ?>
        </ol>
        <?php the_comments_pagination(array('prev_text' => '←', 'next_text' => '→', 'class' => 'ckdd-responses-pagelist')); ?>
    <?php endif; ?>
    <?php
    if (comments_open()) {
        $ckdd_commenter = wp_get_current_commenter();
        $ckdd_req = get_option('require_name_email') ? ' required' : '';
        comment_form(array(
            'title_reply' => 'Để lại bình luận',
            'title_reply_to' => 'Trả lời %s',
            'cancel_reply_link' => 'Hủy',
            'label_submit' => 'Gửi bình luận',
            'title_reply_before' => '<h2 id="reply-title" class="ckdd-responses-headtext">',
            'title_reply_after' => '</h2>',
            'comment_notes_before' => '',
            'logged_in_as' => '',
            'must_log_in' => '<p class="ckdd-responses-anon"><a href="' . esc_url(wp_login_url(get_permalink())) . '">Đăng nhập</a>'
                . (get_option('users_can_register') ? ' hoặc <a href="' . esc_url(wp_registration_url()) . '">đăng ký</a>' : '') . ' để bình luận.</p>',
            'comment_field' => '<p class="comment-form-comment"><label for="comment">Bình luận</label><textarea id="comment" name="comment" rows="5" maxlength="65525" required></textarea></p>',
            'fields' => array(
                'author' => '<p class="comment-form-author"><label for="author">Tên</label><input id="author" name="author" type="text" autocomplete="name" maxlength="245" value="' . esc_attr($ckdd_commenter['comment_author']) . '"' . $ckdd_req . '></p>',
                'email' => '<p class="comment-form-email"><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="email" maxlength="100" value="' . esc_attr($ckdd_commenter['comment_author_email']) . '"' . $ckdd_req . '></p>',
                'cookies' => '<p class="comment-form-cookies-consent"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"' . ($ckdd_commenter['comment_author_email'] ? ' checked' : '') . '> <label for="wp-comment-cookies-consent">Lưu tên và email cho lần bình luận sau.</label></p>',
            ),
        ));
    } elseif ($ckdd_count) {
        echo '<p class="ckdd-voicing-hold">Bình luận đã đóng.</p>';
    }
    ?>
</section>
