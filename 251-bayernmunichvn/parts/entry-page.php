<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s278-shellbox s278-sheetpage s278-sheetpage-doc">
    <?php echo s278_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s278-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s278_gap('Trang đang được biên soạn', S278_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
