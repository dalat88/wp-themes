<?php
defined('ABSPATH') || exit;

$view = s161_view();
$post = get_post();
?>
<div class="s161-container s161-leaf s161-leaf-<?php echo esc_attr($view['view']); ?>">
    <?php echo s161_page_head($view['title'], $view['lead']); ?>
    <div class="s161-leaf-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s161_tail') && trim($post->post_content) !== '') : ?>
        <div class="s161-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
