<?php
defined('ABSPATH') || exit;

$view = s256_view();
$post = get_post();
?>
<div class="s256-holder s256-leaf s256-leaf-<?php echo esc_attr($view['view']); ?>">
    <?php echo s256_page_head($view['title'], $view['lead']); ?>
    <div class="s256-leaf-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s256_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s256-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
