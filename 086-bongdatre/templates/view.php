<?php
defined('ABSPATH') || exit;

$view = s296_view();
$post = get_post();
?>
<div class="s296-casing s296-folio s296-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s296_page_head($view['title'], $view['lead']); ?>
    <div class="s296-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s296_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s296-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
