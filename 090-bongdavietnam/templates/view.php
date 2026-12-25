<?php
defined('ABSPATH') || exit;

$view = s291_view();
$post = get_post();
?>
<div class="s291-holder s291-sheetpage s291-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s291_page_head($view['title'], $view['lead']); ?>
    <div class="s291-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s291_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s291-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
