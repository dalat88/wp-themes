<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s225-shellbox s225-sheetpage s225-sheetpage-doc">
    <?php echo s225_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s225-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s225_gap('Trang đang được biên soạn', S225_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
