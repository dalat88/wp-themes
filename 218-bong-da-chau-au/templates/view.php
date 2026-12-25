<?php
defined('ABSPATH') || exit;

$view = s147_view();
$post = get_post();
?>
<div class="s147-envelope s147-document s147-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s147_page_head($view['title'], $view['lead']); ?>
    <div class="s147-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s147_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s147-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
