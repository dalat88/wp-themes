<?php
defined('ABSPATH') || exit;

$view = s135_view();
$post = get_post();
?>
<div class="s135-container s135-document s135-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s135_page_head($view['title'], $view['lead']); ?>
    <div class="s135-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s135_tail') || in_array($view['view'], array('team', 'match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s135-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
