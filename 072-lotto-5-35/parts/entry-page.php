<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s163-holder s163-leaf s163-leaf-doc">
    <?php echo s163_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s163-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s163_gap('Trang đang được biên soạn', S163_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
