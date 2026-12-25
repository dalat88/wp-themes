<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s241-casing s241-document s241-document-doc">
    <?php echo s241_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s241-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s241_gap('Trang đang được biên soạn', S241_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
