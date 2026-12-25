<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s126-holder s126-sheetpage s126-sheetpage-doc">
    <?php echo s126_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s126-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s126_gap('Trang đang được biên soạn', S126_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
