<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s228-shellbox s228-document s228-document-doc">
    <?php echo s228_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s228-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s228_gap('Trang đang được biên soạn', S228_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
