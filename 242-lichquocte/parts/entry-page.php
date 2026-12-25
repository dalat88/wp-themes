<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s217-container s217-sheetpage s217-sheetpage-doc">
    <?php echo s217_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s217-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s217_gap('Trang đang được biên soạn', S217_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
