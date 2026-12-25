<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s271-envelope s271-document s271-document-doc">
    <?php echo s271_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s271-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s271_gap('Trang đang được biên soạn', S271_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
