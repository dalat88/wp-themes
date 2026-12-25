<?php
defined('ABSPATH') || exit;

$view = s105_view();
$post = get_post();
?>
<div class="s105-casing s105-folio s105-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s105_page_head($view['title'], $view['lead']); ?>
    <div class="s105-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s105_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s105-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
