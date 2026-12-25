<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s291-holder s291-sheetpage s291-sheetpage-doc">
    <?php echo s291_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s291-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s291_gap('Trang đang được biên soạn', S291_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
