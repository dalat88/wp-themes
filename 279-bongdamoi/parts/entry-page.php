<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s252-envelope s252-canvas s252-canvas-doc">
    <?php echo s252_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s252-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s252_gap('Trang đang được biên soạn', S252_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
