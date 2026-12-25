<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s152-holder s152-document s152-document-doc">
    <?php echo s152_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s152-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s152_gap('Trang đang được biên soạn', S152_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
