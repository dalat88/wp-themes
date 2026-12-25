<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s231-casing s231-leaf s231-leaf-doc">
    <?php echo s231_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s231-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s231_gap('Trang đang được biên soạn', S231_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
