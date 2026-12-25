<?php
defined('ABSPATH') || exit;

$view = s262_view();
$post = get_post();
?>
<div class="s262-envelope s262-document s262-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s262_page_head($view['title'], $view['lead']); ?>
    <div class="s262-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s262_tail') || in_array($view['view'], array('team', 'match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s262-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
