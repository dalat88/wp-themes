<?php
defined('ABSPATH') || exit;

$view = s235_view();
$post = get_post();
?>
<div class="s235-outer s235-folio s235-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s235_page_head($view['title'], $view['lead']); ?>
    <div class="s235-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s235_tail') && trim($post->post_content) !== '') : ?>
        <div class="s235-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
