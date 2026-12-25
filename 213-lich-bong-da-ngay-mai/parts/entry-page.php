<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s113-holder s113-sheetpage s113-sheetpage-doc">
    <?php echo s113_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s113-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s113_gap('Trang đang được biên soạn', S113_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
