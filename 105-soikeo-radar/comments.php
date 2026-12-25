<?php
defined('ABSPATH') || exit;
if (post_password_required()) {
    return;
}
$skra_count = (int) get_comments_number();
?>
<section id="comments" class="skra-feedbacks">
    <?php if ($skra_count) : ?>
        <h2 class="skra-feedbacks-subject"><?php echo esc_html($skra_count . ' bình luận'); ?></h2>
        <ol class="comment-list">
            <?php
            wp_list_comments(array(
                'style' => 'ol',
                'avatar_size' => 36,
                'short_ping' => true,
                'callback' => 'skra_comment',
            ));
            ?>
        </ol>
        <?php the_comments_pagination(array('prev_text' => '←', 'next_text' => '→', 'class' => 'skra-feedbacks-pagerow')); ?>
    <?php endif; ?>
    <?php
    if (comments_open()) {
        $skra_commenter = wp_get_current_commenter();
        $skra_req = get_option('require_name_email') ? ' required' : '';
        comment_form(array(
            'title_reply' => 'Để lại bình luận',
            'title_reply_to' => 'Trả lời %s',
            'cancel_reply_link' => 'Hủy',
            'label_submit' => 'Gửi bình luận',
            'title_reply_before' => '<h2 id="reply-title" class="skra-feedbacks-subject">',
            'title_reply_after' => '</h2>',
            'comment_notes_before' => '',
            'logged_in_as' => '',
            'must_log_in' => '<p class="skra-feedbacks-outsider"><a href="' . esc_url(wp_login_url(get_permalink())) . '">Đăng nhập</a>'
                . (get_option('users_can_register') ? ' hoặc <a href="' . esc_url(wp_registration_url()) . '">đăng ký</a>' : '') . ' để bình luận.</p>',
            'comment_field' => '<p class="comment-form-comment"><label for="comment">Bình luận</label><textarea id="comment" name="comment" rows="5" maxlength="65525" required></textarea></p>',
            'fields' => array(
                'author' => '<p class="comment-form-author"><label for="author">Tên</label><input id="author" name="author" type="text" autocomplete="name" maxlength="245" value="' . esc_attr($skra_commenter['comment_author']) . '"' . $skra_req . '></p>',
                'email' => '<p class="comment-form-email"><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="email" maxlength="100" value="' . esc_attr($skra_commenter['comment_author_email']) . '"' . $skra_req . '></p>',
                'cookies' => '<p class="comment-form-cookies-consent"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"' . ($skra_commenter['comment_author_email'] ? ' checked' : '') . '> <label for="wp-comment-cookies-consent">Lưu tên và email cho lần bình luận sau.</label></p>',
            ),
        ));
    } elseif ($skra_count) {
        echo '<p class="skra-statement-patience">Bình luận đã đóng.</p>';
    }
    ?>
</section>
