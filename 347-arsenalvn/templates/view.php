<?php
defined('ABSPATH') || exit;

$view = s273_view();
$post = get_post();
?>
<div class="s273-holder s273-canvas s273-canvas-<?php echo esc_attr($view['view']); ?>">
    <?php echo s273_page_head($view['title'], $view['lead']); ?>
    <div class="s273-canvas-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s273_tail') && trim($post->post_content) !== '') : ?>
        <div class="s273-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
