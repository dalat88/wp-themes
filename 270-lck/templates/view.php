<?php
defined('ABSPATH') || exit;

$view = s183_view();
$post = get_post();
?>
<div class="s183-holder s183-leaf s183-leaf-<?php echo esc_attr($view['view']); ?>">
    <?php echo s183_page_head($view['title'], $view['lead']); ?>
    <div class="s183-leaf-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s183_tail') && trim($post->post_content) !== '') : ?>
        <div class="s183-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
