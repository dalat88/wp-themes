<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s276-casing s276-folio s276-folio-doc">
    <?php echo s276_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s276-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s276_gap('Trang đang được biên soạn', S276_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
