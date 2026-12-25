<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s272-holder s272-document s272-document-doc">
    <?php echo s272_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s272-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s272_gap('Trang đang được biên soạn', S272_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
