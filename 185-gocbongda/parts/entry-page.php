<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s259-holder s259-sheetpage s259-sheetpage-doc">
    <?php echo s259_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s259-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s259_gap('Trang đang được biên soạn', S259_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
