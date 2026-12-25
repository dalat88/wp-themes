<?php
defined('ABSPATH') || exit;

$view = s186_view();
$post = get_post();
?>
<div class="s186-holder s186-sheetpage s186-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s186_page_head($view['title'], $view['lead']); ?>
    <div class="s186-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s186_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s186-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
