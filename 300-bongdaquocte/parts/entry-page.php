<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s258-holder s258-canvas s258-canvas-doc">
    <?php echo s258_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s258-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s258_gap('Trang đang được biên soạn', S258_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
