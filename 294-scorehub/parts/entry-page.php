<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s207-casing s207-canvas s207-canvas-doc">
    <?php echo s207_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s207-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s207_gap('Trang đang được biên soạn', S207_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
