<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s299-holder s299-document s299-document-doc">
    <?php echo s299_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s299-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s299_gap('Trang đang được biên soạn', S299_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
