<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s262-envelope s262-document s262-document-doc">
    <?php echo s262_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s262-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s262_gap('Trang đang được biên soạn', S262_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
