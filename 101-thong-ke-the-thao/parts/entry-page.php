<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s199-casing s199-document s199-document-doc">
    <?php echo s199_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s199-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s199_gap('Trang đang được biên soạn', S199_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
