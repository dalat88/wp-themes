<?php
defined('ABSPATH') || exit;

$view = s207_view();
$post = get_post();
?>
<div class="s207-casing s207-canvas s207-canvas-<?php echo esc_attr($view['view']); ?>">
    <?php echo s207_page_head($view['title'], $view['lead']); ?>
    <div class="s207-canvas-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s207_tail') && trim($post->post_content) !== '') : ?>
        <div class="s207-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
