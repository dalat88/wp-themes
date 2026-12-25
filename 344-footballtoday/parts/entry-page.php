<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s218-holder s218-document s218-document-doc">
    <?php echo s218_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s218-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s218_gap('Trang đang được biên soạn', S218_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
