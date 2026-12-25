<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s186-holder s186-sheetpage s186-sheetpage-doc">
    <?php echo s186_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s186-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s186_gap('Trang đang được biên soạn', S186_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
