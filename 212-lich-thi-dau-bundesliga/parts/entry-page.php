<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s119-casing s119-canvas s119-canvas-doc">
    <?php echo s119_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s119-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s119_gap('Trang đang được biên soạn', S119_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
