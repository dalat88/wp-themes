<?php
defined('ABSPATH') || exit;

$view = s223_view();
$post = get_post();
?>
<div class="s223-holder s223-leaf s223-leaf-<?php echo esc_attr($view['view']); ?>">
    <?php echo s223_page_head($view['title'], $view['lead']); ?>
    <div class="s223-leaf-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s223_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s223-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
