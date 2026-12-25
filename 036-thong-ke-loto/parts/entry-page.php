<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s158-holder s158-folio s158-folio-doc">
    <?php echo s158_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s158-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s158_gap('Trang đang được biên soạn', S158_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
