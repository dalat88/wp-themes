<?php
defined('ABSPATH') || exit;

$view = s114_view();
$post = get_post();
?>
<div class="s114-envelope s114-leaf s114-leaf-<?php echo esc_attr($view['view']); ?>">
    <?php echo s114_page_head($view['title'], $view['lead']); ?>
    <div class="s114-leaf-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s114_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s114-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
