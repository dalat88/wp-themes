<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s181-container s181-canvas s181-canvas-doc">
    <?php echo s181_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s181-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s181_gap('Trang đang được biên soạn', S181_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
