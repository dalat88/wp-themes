<?php
defined('ABSPATH') || exit;

$view = s300_view();
$post = get_post();
?>
<div class="s300-outer s300-document s300-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s300_page_head($view['title'], $view['lead']); ?>
    <div class="s300-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s300_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s300-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
