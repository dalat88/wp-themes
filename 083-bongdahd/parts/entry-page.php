<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s248-outer s248-canvas s248-canvas-doc">
    <?php echo s248_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s248-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s248_gap('Trang đang được biên soạn', S248_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
