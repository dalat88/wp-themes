<?php
defined('ABSPATH') || exit;

$view = s181_view();
$post = get_post();
?>
<div class="s181-container s181-canvas s181-canvas-<?php echo esc_attr($view['view']); ?>">
    <?php echo s181_page_head($view['title'], $view['lead']); ?>
    <div class="s181-canvas-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s181_tail') && trim($post->post_content) !== '') : ?>
        <div class="s181-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
