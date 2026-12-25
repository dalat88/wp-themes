<?php
defined('ABSPATH') || exit;

$view = s219_view();
$post = get_post();
?>
<div class="s219-holder s219-sheetpage s219-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s219_page_head($view['title'], $view['lead']); ?>
    <div class="s219-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s219_tail') && trim($post->post_content) !== '') : ?>
        <div class="s219-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
