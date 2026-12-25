<?php
defined('ABSPATH') || exit;

$view = s215_view();
$post = get_post();
?>
<div class="s215-holder s215-leaf s215-leaf-<?php echo esc_attr($view['view']); ?>">
    <?php echo s215_page_head($view['title'], $view['lead']); ?>
    <div class="s215-leaf-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s215_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s215-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
