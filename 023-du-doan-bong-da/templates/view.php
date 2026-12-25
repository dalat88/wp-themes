<?php
defined('ABSPATH') || exit;

$view = s132_view();
$post = get_post();
?>
<div class="s132-envelope s132-sheetpage s132-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s132_page_head($view['title'], $view['lead']); ?>
    <div class="s132-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s132_tail') || in_array($view['view'], array('team', 'match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s132-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
