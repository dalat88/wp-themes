<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s265-casing s265-leaf s265-leaf-doc">
    <?php echo s265_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s265-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s265_gap('Trang đang được biên soạn', S265_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
