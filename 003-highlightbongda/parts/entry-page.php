<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s244-holder s244-document s244-document-doc">
    <?php echo s244_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s244-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s244_gap('Trang đang được biên soạn', S244_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
