<?php
defined('ABSPATH') || exit;

$view = s270_view();
$post = get_post();
?>
<div class="s270-holder s270-leaf s270-leaf-<?php echo esc_attr($view['view']); ?>">
    <?php echo s270_page_head($view['title'], $view['lead']); ?>
    <div class="s270-leaf-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s270_tail') || in_array($view['view'], array('team', 'match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s270-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
