<?php
defined('ABSPATH') || exit;

$view = s220_view();
$post = get_post();
?>
<div class="s220-holder s220-document s220-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s220_page_head($view['title'], $view['lead']); ?>
    <div class="s220-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s220_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s220-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
