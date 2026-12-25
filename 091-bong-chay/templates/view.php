<?php
defined('ABSPATH') || exit;

$view = s178_view();
$post = get_post();
?>
<div class="s178-container s178-folio s178-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s178_page_head($view['title'], $view['lead']); ?>
    <div class="s178-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s178_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s178-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
