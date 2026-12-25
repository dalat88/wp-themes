<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s273-holder s273-canvas s273-canvas-doc">
    <?php echo s273_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s273-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s273_gap('Trang đang được biên soạn', S273_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
