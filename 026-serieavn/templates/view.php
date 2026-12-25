<?php
defined('ABSPATH') || exit;

$view = s265_view();
$post = get_post();
?>
<div class="s265-casing s265-leaf s265-leaf-<?php echo esc_attr($view['view']); ?>">
    <?php echo s265_page_head($view['title'], $view['lead']); ?>
    <div class="s265-leaf-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s265_tail') || in_array($view['view'], array('team', 'match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s265-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
