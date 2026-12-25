<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s168-holder s168-document s168-document-doc">
    <?php echo s168_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s168-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s168_gap('Trang đang được biên soạn', S168_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
