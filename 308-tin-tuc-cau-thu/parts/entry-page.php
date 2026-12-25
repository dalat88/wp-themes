<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s149-holder s149-sheetpage s149-sheetpage-doc">
    <?php echo s149_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s149-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s149_gap('Trang đang được biên soạn', S149_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
