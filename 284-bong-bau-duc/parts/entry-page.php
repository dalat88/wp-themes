<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s179-casing s179-sheetpage s179-sheetpage-doc">
    <?php echo s179_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s179-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s179_gap('Trang đang được biên soạn', S179_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
