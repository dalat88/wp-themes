<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s103-container s103-sheetpage s103-sheetpage-doc">
    <?php echo s103_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s103-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s103_gap('Trang đang được biên soạn', S103_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
