<?php
defined('ABSPATH') || exit;

$view = s198_view();
$post = get_post();
?>
<div class="s198-casing s198-sheetpage s198-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s198_page_head($view['title'], $view['lead']); ?>
    <div class="s198-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s198_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s198-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
