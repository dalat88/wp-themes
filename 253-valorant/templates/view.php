<?php
defined('ABSPATH') || exit;

$view = s187_view();
$post = get_post();
?>
<div class="s187-holder s187-sheetpage s187-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s187_page_head($view['title'], $view['lead']); ?>
    <div class="s187-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s187_tail') && trim($post->post_content) !== '') : ?>
        <div class="s187-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
