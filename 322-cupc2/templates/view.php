<?php
defined('ABSPATH') || exit;

$view = s263_view();
$post = get_post();
?>
<div class="s263-envelope s263-document s263-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s263_page_head($view['title'], $view['lead']); ?>
    <div class="s263-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s263_tail') && trim($post->post_content) !== '') : ?>
        <div class="s263-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
