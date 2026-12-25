<?php
defined('ABSPATH') || exit;

$view = s297_view();
$post = get_post();
?>
<div class="s297-shellbox s297-document s297-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s297_page_head($view['title'], $view['lead']); ?>
    <div class="s297-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s297_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s297-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
