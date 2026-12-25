<?php
defined('ABSPATH') || exit;

$view = s289_view();
$post = get_post();
?>
<div class="s289-container s289-leaf s289-leaf-<?php echo esc_attr($view['view']); ?>">
    <?php echo s289_page_head($view['title'], $view['lead']); ?>
    <div class="s289-leaf-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s289_tail') && trim($post->post_content) !== '') : ?>
        <div class="s289-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
