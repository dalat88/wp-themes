<?php
defined('ABSPATH') || exit;

$view = s192_view();
$post = get_post();
?>
<div class="s192-envelope s192-document s192-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s192_page_head($view['title'], $view['lead']); ?>
    <div class="s192-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s192_tail') && trim($post->post_content) !== '') : ?>
        <div class="s192-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
