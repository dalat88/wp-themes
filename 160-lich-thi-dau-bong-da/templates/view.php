<?php
defined('ABSPATH') || exit;

$view = s111_view();
$post = get_post();
?>
<div class="s111-casing s111-document s111-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s111_page_head($view['title'], $view['lead']); ?>
    <div class="s111-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s111_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s111-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
