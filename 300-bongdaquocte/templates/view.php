<?php
defined('ABSPATH') || exit;

$view = s258_view();
$post = get_post();
?>
<div class="s258-holder s258-canvas s258-canvas-<?php echo esc_attr($view['view']); ?>">
    <?php echo s258_page_head($view['title'], $view['lead']); ?>
    <div class="s258-canvas-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s258_tail') && trim($post->post_content) !== '') : ?>
        <div class="s258-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
