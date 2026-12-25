<?php
defined('ABSPATH') || exit;

$view = s205_view();
$post = get_post();
?>
<div class="s205-holder s205-leaf s205-leaf-<?php echo esc_attr($view['view']); ?>">
    <?php echo s205_page_head($view['title'], $view['lead']); ?>
    <div class="s205-leaf-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s205_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s205-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
