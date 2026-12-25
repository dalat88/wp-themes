<?php
defined('ABSPATH') || exit;

$view = s167_view();
$post = get_post();
?>
<div class="s167-shellbox s167-leaf s167-leaf-<?php echo esc_attr($view['view']); ?>">
    <?php echo s167_page_head($view['title'], $view['lead']); ?>
    <div class="s167-leaf-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s167_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s167-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
