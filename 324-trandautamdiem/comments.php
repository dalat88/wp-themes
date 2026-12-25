<?php
defined('ABSPATH') || exit;

if (post_password_required()) {
    return;
}
?>
<section id="comments" class="s239-comments">
    <?php if (have_comments()) : ?>
        <h2 class="s239-section-title"><?php echo esc_html(get_comments_number() . ' bình luận'); ?></h2>
        <ol class="s239-comment-list">
            <?php wp_list_comments(array('style' => 'ol', 'avatar_size' => 40, 'short_ping' => true)); ?>
        </ol>
        <?php the_comments_pagination(array('prev_text' => 'Trước', 'next_text' => 'Sau')); ?>
    <?php endif; ?>
    <?php comment_form(array('title_reply' => 'Viết bình luận', 'label_submit' => 'Gửi bình luận')); ?>
</section>
