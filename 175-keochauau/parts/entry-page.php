<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s226-shellbox s226-sheetpage s226-sheetpage-doc">
    <?php echo s226_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s226-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s226_gap('Trang đang được biên soạn', S226_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
