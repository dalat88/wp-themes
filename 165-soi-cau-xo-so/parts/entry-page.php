<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s159-holder s159-sheetpage s159-sheetpage-doc">
    <?php echo s159_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s159-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s159_gap('Trang đang được biên soạn', S159_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
