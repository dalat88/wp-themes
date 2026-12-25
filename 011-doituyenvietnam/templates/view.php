<?php
defined('ABSPATH') || exit;

$view = s292_view();
$post = get_post();
?>
<div class="s292-envelope s292-sheetpage s292-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s292_page_head($view['title'], $view['lead']); ?>
    <div class="s292-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s292_tail') || in_array($view['view'], array('team', 'match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s292-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
