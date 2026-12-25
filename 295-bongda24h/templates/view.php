<?php
defined('ABSPATH') || exit;

$view = s203_view();
$post = get_post();
?>
<div class="s203-holder s203-leaf s203-leaf-<?php echo esc_attr($view['view']); ?>">
    <?php echo s203_page_head($view['title'], $view['lead']); ?>
    <div class="s203-leaf-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s203_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s203-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
