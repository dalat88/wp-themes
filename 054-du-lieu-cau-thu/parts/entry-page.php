<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s195-shellbox s195-sheetpage s195-sheetpage-doc">
    <?php echo s195_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s195-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s195_gap('Trang đang được biên soạn', S195_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
