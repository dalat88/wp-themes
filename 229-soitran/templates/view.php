<?php
defined('ABSPATH') || exit;

$view = s236_view();
$post = get_post();
?>
<div class="s236-shellbox s236-canvas s236-canvas-<?php echo esc_attr($view['view']); ?>">
    <?php echo s236_page_head($view['title'], $view['lead']); ?>
    <div class="s236-canvas-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s236_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s236-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
