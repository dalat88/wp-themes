<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s229-holder s229-sheetpage s229-sheetpage-doc">
    <?php echo s229_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s229-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s229_gap('Trang đang được biên soạn', S229_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
