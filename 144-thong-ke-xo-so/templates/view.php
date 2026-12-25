<?php
defined('ABSPATH') || exit;

$view = s157_view();
$post = get_post();
?>
<div class="s157-container s157-leaf s157-leaf-<?php echo esc_attr($view['view']); ?>">
    <?php echo s157_page_head($view['title'], $view['lead']); ?>
    <div class="s157-leaf-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s157_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s157-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
