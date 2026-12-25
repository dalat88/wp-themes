<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s125-casing s125-canvas s125-canvas-doc">
    <?php echo s125_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s125-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s125_gap('Trang đang được biên soạn', S125_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
