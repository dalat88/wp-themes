<?php
defined('ABSPATH') || exit;

$view = s280_view();
$post = get_post();
?>
<div class="s280-envelope s280-leaf s280-leaf-<?php echo esc_attr($view['view']); ?>">
    <?php echo s280_page_head($view['title'], $view['lead']); ?>
    <div class="s280-leaf-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s280_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s280-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
