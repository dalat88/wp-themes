<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s101-container s101-folio s101-folio-doc">
    <?php echo s101_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s101-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s101_gap('Trang đang được biên soạn', S101_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
