<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s106-casing s106-document s106-document-doc">
    <?php echo s106_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s106-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s106_gap('Trang đang được biên soạn', S106_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
