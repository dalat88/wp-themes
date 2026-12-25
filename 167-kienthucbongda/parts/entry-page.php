<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s298-envelope s298-canvas s298-canvas-doc">
    <?php echo s298_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s298-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s298_gap('Trang đang được biên soạn', S298_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
