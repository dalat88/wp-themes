<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s280-envelope s280-leaf s280-leaf-doc">
    <?php echo s280_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s280-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s280_gap('Trang đang được biên soạn', S280_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
