<?php
defined('ABSPATH') || exit;

$view = s155_view();
$post = get_post();
?>
<div class="s155-holder s155-sheetpage s155-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s155_page_head($view['title'], $view['lead']); ?>
    <div class="s155-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s155_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s155-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
