<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s116-casing s116-document s116-document-doc">
    <?php echo s116_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s116-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s116_gap('Trang đang được biên soạn', S116_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
