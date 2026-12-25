<?php
defined('ABSPATH') || exit;

$view = s160_view();
$post = get_post();
?>
<div class="s160-envelope s160-document s160-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s160_page_head($view['title'], $view['lead']); ?>
    <div class="s160-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s160_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s160-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
