<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s121-holder s121-document s121-document-doc">
    <?php echo s121_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s121-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s121_gap('Trang đang được biên soạn', S121_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
