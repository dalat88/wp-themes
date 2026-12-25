<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s288-shellbox s288-sheetpage s288-sheetpage-doc">
    <?php echo s288_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s288-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s288_gap('Trang đang được biên soạn', S288_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
