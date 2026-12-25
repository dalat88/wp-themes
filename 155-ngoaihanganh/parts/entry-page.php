<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s261-shellbox s261-canvas s261-canvas-doc">
    <?php echo s261_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s261-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s261_gap('Trang đang được biên soạn', S261_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
