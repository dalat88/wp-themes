<?php
defined('ABSPATH') || exit;

$view = s211_view();
$post = get_post();
?>
<div class="s211-envelope s211-folio s211-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s211_page_head($view['title'], $view['lead']); ?>
    <div class="s211-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s211_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s211-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
