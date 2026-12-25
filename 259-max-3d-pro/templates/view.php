<?php
defined('ABSPATH') || exit;

$view = s165_view();
$post = get_post();
?>
<div class="s165-container s165-sheetpage s165-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s165_page_head($view['title'], $view['lead']); ?>
    <div class="s165-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s165_tail') && trim($post->post_content) !== '') : ?>
        <div class="s165-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
