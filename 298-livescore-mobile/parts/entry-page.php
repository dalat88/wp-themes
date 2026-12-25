<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s107-holder s107-canvas s107-canvas-doc">
    <?php echo s107_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s107-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s107_gap('Trang đang được biên soạn', S107_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
