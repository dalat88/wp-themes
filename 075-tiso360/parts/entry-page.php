<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s204-container s204-sheetpage s204-sheetpage-doc">
    <?php echo s204_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s204-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s204_gap('Trang đang được biên soạn', S204_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
