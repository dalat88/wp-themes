<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s184-shellbox s184-canvas s184-canvas-doc">
    <?php echo s184_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s184-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s184_gap('Trang đang được biên soạn', S184_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
