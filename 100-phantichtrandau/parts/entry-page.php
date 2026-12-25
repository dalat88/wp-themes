<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s234-casing s234-canvas s234-canvas-doc">
    <?php echo s234_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s234-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s234_gap('Trang đang được biên soạn', S234_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
