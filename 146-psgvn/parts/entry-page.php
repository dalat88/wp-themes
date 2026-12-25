<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s279-container s279-canvas s279-canvas-doc">
    <?php echo s279_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s279-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s279_gap('Trang đang được biên soạn', S279_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
