<?php
defined('ABSPATH') || exit;

$view = s197_view();
$post = get_post();
?>
<div class="s197-shellbox s197-document s197-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s197_page_head($view['title'], $view['lead']); ?>
    <div class="s197-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s197_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s197-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
