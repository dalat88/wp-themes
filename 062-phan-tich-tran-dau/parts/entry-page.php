<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s134-shellbox s134-sheetpage s134-sheetpage-doc">
    <?php echo s134_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s134-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s134_gap('Trang đang được biên soạn', S134_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
