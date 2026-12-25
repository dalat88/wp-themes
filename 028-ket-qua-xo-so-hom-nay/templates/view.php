<?php
defined('ABSPATH') || exit;

$view = s152_view();
$post = get_post();
?>
<div class="s152-holder s152-document s152-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s152_page_head($view['title'], $view['lead']); ?>
    <div class="s152-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s152_tail') || in_array($view['view'], array('team', 'match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s152-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
