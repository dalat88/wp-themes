<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s300-outer s300-document s300-document-doc">
    <?php echo s300_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s300-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s300_gap('Trang đang được biên soạn', S300_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
