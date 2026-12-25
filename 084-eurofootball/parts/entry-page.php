<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s269-outer s269-leaf s269-leaf-doc">
    <?php echo s269_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s269-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s269_gap('Trang đang được biên soạn', S269_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
