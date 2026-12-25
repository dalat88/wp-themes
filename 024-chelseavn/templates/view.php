<?php
defined('ABSPATH') || exit;

$view = s275_view();
$post = get_post();
?>
<div class="s275-casing s275-canvas s275-canvas-<?php echo esc_attr($view['view']); ?>">
    <?php echo s275_page_head($view['title'], $view['lead']); ?>
    <div class="s275-canvas-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s275_tail') || in_array($view['view'], array('team', 'match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s275-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
