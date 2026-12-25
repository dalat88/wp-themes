<?php
defined('ABSPATH') || exit;

$view = s209_view();
$post = get_post();
?>
<div class="s209-holder s209-leaf s209-leaf-<?php echo esc_attr($view['view']); ?>">
    <?php echo s209_page_head($view['title'], $view['lead']); ?>
    <div class="s209-leaf-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s209_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s209-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
