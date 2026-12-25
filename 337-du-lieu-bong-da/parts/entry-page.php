<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s191-holder s191-leaf s191-leaf-doc">
    <?php echo s191_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s191-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s191_gap('Trang đang được biên soạn', S191_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
