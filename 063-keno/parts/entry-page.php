<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s166-casing s166-canvas s166-canvas-doc">
    <?php echo s166_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s166-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s166_gap('Trang đang được biên soạn', S166_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
