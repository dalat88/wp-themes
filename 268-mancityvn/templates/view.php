<?php
defined('ABSPATH') || exit;

$view = s274_view();
$post = get_post();
?>
<div class="s274-holder s274-canvas s274-canvas-<?php echo esc_attr($view['view']); ?>">
    <?php echo s274_page_head($view['title'], $view['lead']); ?>
    <div class="s274-canvas-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s274_tail') && trim($post->post_content) !== '') : ?>
        <div class="s274-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
