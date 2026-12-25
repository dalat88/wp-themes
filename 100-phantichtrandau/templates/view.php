<?php
defined('ABSPATH') || exit;

$view = s234_view();
$post = get_post();
?>
<div class="s234-casing s234-canvas s234-canvas-<?php echo esc_attr($view['view']); ?>">
    <?php echo s234_page_head($view['title'], $view['lead']); ?>
    <div class="s234-canvas-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s234_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s234-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
