<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s236-shellbox s236-canvas s236-canvas-doc">
    <?php echo s236_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s236-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s236_gap('Trang đang được biên soạn', S236_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
