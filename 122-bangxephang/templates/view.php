<?php
defined('ABSPATH') || exit;

$view = s286_view();
$post = get_post();
?>
<div class="s286-outer s286-sheetpage s286-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s286_page_head($view['title'], $view['lead']); ?>
    <div class="s286-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s286_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s286-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
