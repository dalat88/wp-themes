<?php
defined('ABSPATH') || exit;

$view = s216_view();
$post = get_post();
?>
<div class="s216-holder s216-canvas s216-canvas-<?php echo esc_attr($view['view']); ?>">
    <?php echo s216_page_head($view['title'], $view['lead']); ?>
    <div class="s216-canvas-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s216_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s216-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
