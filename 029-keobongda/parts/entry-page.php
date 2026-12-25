<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s230-holder s230-document s230-document-doc">
    <?php echo s230_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s230-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s230_gap('Trang đang được biên soạn', S230_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
