<?php
defined('ABSPATH') || exit;

$view = s101_view();
$post = get_post();
?>
<div class="s101-container s101-folio s101-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s101_page_head($view['title'], $view['lead']); ?>
    <div class="s101-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s101_tail') && trim($post->post_content) !== '') : ?>
        <div class="s101-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
