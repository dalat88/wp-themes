<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s249-casing s249-document s249-document-doc">
    <?php echo s249_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s249-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s249_gap('Trang đang được biên soạn', S249_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
