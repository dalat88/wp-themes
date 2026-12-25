<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s264-holder s264-canvas s264-canvas-doc">
    <?php echo s264_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s264-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s264_gap('Trang đang được biên soạn', S264_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
