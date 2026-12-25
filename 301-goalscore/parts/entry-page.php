<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s201-outer s201-canvas s201-canvas-doc">
    <?php echo s201_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s201-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s201_gap('Trang đang được biên soạn', S201_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
