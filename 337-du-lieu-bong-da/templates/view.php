<?php
defined('ABSPATH') || exit;

$view = s191_view();
$post = get_post();
?>
<div class="s191-holder s191-leaf s191-leaf-<?php echo esc_attr($view['view']); ?>">
    <?php echo s191_page_head($view['title'], $view['lead']); ?>
    <div class="s191-leaf-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s191_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s191-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
