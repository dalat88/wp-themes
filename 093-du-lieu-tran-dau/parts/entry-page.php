<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s196-shellbox s196-canvas s196-canvas-doc">
    <?php echo s196_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s196-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s196_gap('Trang đang được biên soạn', S196_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
