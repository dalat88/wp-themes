<?php
defined('ABSPATH') || exit;

$view = s138_view();
$post = get_post();
?>
<div class="s138-container s138-document s138-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s138_page_head($view['title'], $view['lead']); ?>
    <div class="s138-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s138_tail') && trim($post->post_content) !== '') : ?>
        <div class="s138-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
