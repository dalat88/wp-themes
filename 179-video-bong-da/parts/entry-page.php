<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s150-envelope s150-sheetpage s150-sheetpage-doc">
    <?php echo s150_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s150-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s150_gap('Trang đang được biên soạn', S150_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
