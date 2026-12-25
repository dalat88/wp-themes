<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s156-casing s156-folio s156-folio-doc">
    <?php echo s156_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s156-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s156_gap('Trang đang được biên soạn', S156_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
