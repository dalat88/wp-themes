<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s245-casing s245-sheetpage s245-sheetpage-doc">
    <?php echo s245_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s245-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s245_gap('Trang đang được biên soạn', S245_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
