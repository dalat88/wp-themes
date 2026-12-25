<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s145-holder s145-sheetpage s145-sheetpage-doc">
    <?php echo s145_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s145-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s145_gap('Trang đang được biên soạn', S145_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
