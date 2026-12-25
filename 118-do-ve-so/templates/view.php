<?php
defined('ABSPATH') || exit;

$view = s169_view();
$post = get_post();
?>
<div class="s169-casing s169-leaf s169-leaf-<?php echo esc_attr($view['view']); ?>">
    <?php echo s169_page_head($view['title'], $view['lead']); ?>
    <div class="s169-leaf-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s169_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s169-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
