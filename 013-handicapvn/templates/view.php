<?php
defined('ABSPATH') || exit;

$view = s224_view();
$post = get_post();
?>
<div class="s224-container s224-sheetpage s224-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s224_page_head($view['title'], $view['lead']); ?>
    <div class="s224-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s224_tail') || in_array($view['view'], array('team', 'match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s224-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
