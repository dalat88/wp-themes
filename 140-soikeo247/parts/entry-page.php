<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s221-envelope s221-canvas s221-canvas-doc">
    <?php echo s221_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s221-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s221_gap('Trang đang được biên soạn', S221_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
