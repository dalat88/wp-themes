<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s286-outer s286-sheetpage s286-sheetpage-doc">
    <?php echo s286_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s286-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s286_gap('Trang đang được biên soạn', S286_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
