<?php
defined('ABSPATH') || exit;
if (post_password_required()) {
    return;
}
$utts_count = (int) get_comments_number();
?>
<section id="comments" class="utts-feedbacks">
    <?php if ($utts_count) : ?>
        <h2 class="utts-feedbacks-caption"><?php echo esc_html($utts_count . ' bình luận'); ?></h2>
        <ol class="comment-list">
            <?php
            wp_list_comments(array(
                'style' => 'ol',
                'avatar_size' => 36,
                'short_ping' => true,
                'callback' => 'utts_comment',
            ));
            ?>
        </ol>
        <?php the_comments_pagination(array('prev_text' => '←', 'next_text' => '→', 'class' => 'utts-feedbacks-pagelist')); ?>
    <?php endif; ?>
    <?php
    if (comments_open()) {
        $utts_commenter = wp_get_current_commenter();
        $utts_req = get_option('require_name_email') ? ' required' : '';
        comment_form(array(
            'title_reply' => 'Để lại bình luận',
            'title_reply_to' => 'Trả lời %s',
            'cancel_reply_link' => 'Hủy',
            'label_submit' => 'Gửi bình luận',
            'title_reply_before' => '<h2 id="reply-title" class="utts-feedbacks-caption">',
            'title_reply_after' => '</h2>',
            'comment_notes_before' => '',
            'logged_in_as' => '',
            'must_log_in' => '<p class="utts-feedbacks-outsider"><a href="' . esc_url(wp_login_url(get_permalink())) . '">Đăng nhập</a>'
                . (get_option('users_can_register') ? ' hoặc <a href="' . esc_url(wp_registration_url()) . '">đăng ký</a>' : '') . ' để bình luận.</p>',
            'comment_field' => '<p class="comment-form-comment"><label for="comment">Bình luận</label><textarea id="comment" name="comment" rows="5" maxlength="65525" required></textarea></p>',
            'fields' => array(
                'author' => '<p class="comment-form-author"><label for="author">Tên</label><input id="author" name="author" type="text" autocomplete="name" maxlength="245" value="' . esc_attr($utts_commenter['comment_author']) . '"' . $utts_req . '></p>',
                'email' => '<p class="comment-form-email"><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="email" maxlength="100" value="' . esc_attr($utts_commenter['comment_author_email']) . '"' . $utts_req . '></p>',
                'cookies' => '<p class="comment-form-cookies-consent"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"' . ($utts_commenter['comment_author_email'] ? ' checked' : '') . '> <label for="wp-comment-cookies-consent">Lưu tên và email cho lần bình luận sau.</label></p>',
            ),
        ));
    } elseif ($utts_count) {
        echo '<p class="utts-voicing-pending">Bình luận đã đóng.</p>';
    }
    ?>
</section>
