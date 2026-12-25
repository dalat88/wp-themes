<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s220-holder s220-document s220-document-doc">
    <?php echo s220_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s220-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s220_gap('Trang đang được biên soạn', S220_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
