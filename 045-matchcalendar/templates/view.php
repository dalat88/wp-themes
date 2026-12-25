<?php
defined('ABSPATH') || exit;

$view = s213_view();
$post = get_post();
?>
<div class="s213-outer s213-leaf s213-leaf-<?php echo esc_attr($view['view']); ?>">
    <?php echo s213_page_head($view['title'], $view['lead']); ?>
    <div class="s213-leaf-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s213_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s213-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
