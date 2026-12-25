<?php
defined('ABSPATH') || exit;

$view = s179_view();
$post = get_post();
?>
<div class="s179-casing s179-sheetpage s179-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s179_page_head($view['title'], $view['lead']); ?>
    <div class="s179-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s179_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s179-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
