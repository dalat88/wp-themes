<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s160-envelope s160-document s160-document-doc">
    <?php echo s160_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s160-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s160_gap('Trang đang được biên soạn', S160_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
