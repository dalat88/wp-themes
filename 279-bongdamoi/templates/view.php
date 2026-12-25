<?php
defined('ABSPATH') || exit;

$view = s252_view();
$post = get_post();
?>
<div class="s252-envelope s252-canvas s252-canvas-<?php echo esc_attr($view['view']); ?>">
    <?php echo s252_page_head($view['title'], $view['lead']); ?>
    <div class="s252-canvas-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s252_tail') && trim($post->post_content) !== '') : ?>
        <div class="s252-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
