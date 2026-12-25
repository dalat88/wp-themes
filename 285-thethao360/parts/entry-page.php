<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s257-shellbox s257-sheetpage s257-sheetpage-doc">
    <?php echo s257_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s257-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s257_gap('Trang đang được biên soạn', S257_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
