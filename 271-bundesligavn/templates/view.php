<?php
defined('ABSPATH') || exit;

$view = s266_view();
$post = get_post();
?>
<div class="s266-shellbox s266-document s266-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s266_page_head($view['title'], $view['lead']); ?>
    <div class="s266-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s266_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s266-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
