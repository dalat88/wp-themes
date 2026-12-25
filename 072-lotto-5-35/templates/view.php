<?php
defined('ABSPATH') || exit;

$view = s163_view();
$post = get_post();
?>
<div class="s163-holder s163-leaf s163-leaf-<?php echo esc_attr($view['view']); ?>">
    <?php echo s163_page_head($view['title'], $view['lead']); ?>
    <div class="s163-leaf-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s163_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s163-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
