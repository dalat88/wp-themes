<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s154-container s154-document s154-document-doc">
    <?php echo s154_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s154-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s154_gap('Trang đang được biên soạn', S154_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
