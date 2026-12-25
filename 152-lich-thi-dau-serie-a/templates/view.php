<?php
defined('ABSPATH') || exit;

$view = s118_view();
$post = get_post();
?>
<div class="s118-envelope s118-sheetpage s118-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s118_page_head($view['title'], $view['lead']); ?>
    <div class="s118-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s118_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s118-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
