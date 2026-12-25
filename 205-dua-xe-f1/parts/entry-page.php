<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s180-casing s180-document s180-document-doc">
    <?php echo s180_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s180-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s180_gap('Trang đang được biên soạn', S180_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
