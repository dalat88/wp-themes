<?php
defined('ABSPATH') || exit;

$view = s141_view();
$post = get_post();
?>
<div class="s141-outer s141-document s141-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s141_page_head($view['title'], $view['lead']); ?>
    <div class="s141-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s141_tail') || in_array($view['view'], array('team', 'match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s141-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
