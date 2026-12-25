<?php
defined('ABSPATH') || exit;

$view = s112_view();
$post = get_post();
?>
<div class="s112-outer s112-leaf s112-leaf-<?php echo esc_attr($view['view']); ?>">
    <?php echo s112_page_head($view['title'], $view['lead']); ?>
    <div class="s112-leaf-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s112_tail') && trim($post->post_content) !== '') : ?>
        <div class="s112-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
