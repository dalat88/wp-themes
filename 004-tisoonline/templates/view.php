<?php
defined('ABSPATH') || exit;

$view = s208_view();
$post = get_post();
?>
<div class="s208-casing s208-sheetpage s208-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s208_page_head($view['title'], $view['lead']); ?>
    <div class="s208-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s208_tail') || in_array($view['view'], array('team', 'match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s208-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
