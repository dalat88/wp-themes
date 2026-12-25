<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s281-container s281-document s281-document-doc">
    <?php echo s281_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s281-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s281_gap('Trang đang được biên soạn', S281_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
