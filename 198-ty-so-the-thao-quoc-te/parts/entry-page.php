<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s200-casing s200-document s200-document-doc">
    <?php echo s200_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s200-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s200_gap('Trang đang được biên soạn', S200_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
