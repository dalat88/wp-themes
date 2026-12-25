<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s233-casing s233-sheetpage s233-sheetpage-doc">
    <?php echo s233_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s233-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s233_gap('Trang đang được biên soạn', S233_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
