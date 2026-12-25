<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s135-container s135-document s135-document-doc">
    <?php echo s135_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s135-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s135_gap('Trang đang được biên soạn', S135_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
