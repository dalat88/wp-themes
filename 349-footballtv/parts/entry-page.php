<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s243-casing s243-sheetpage s243-sheetpage-doc">
    <?php echo s243_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s243-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s243_gap('Trang đang được biên soạn', S243_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
