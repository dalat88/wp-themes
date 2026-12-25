<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s275-casing s275-canvas s275-canvas-doc">
    <?php echo s275_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s275-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s275_gap('Trang đang được biên soạn', S275_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
