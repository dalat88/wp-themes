<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s104-holder s104-canvas s104-canvas-doc">
    <?php echo s104_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s104-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s104_gap('Trang đang được biên soạn', S104_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
