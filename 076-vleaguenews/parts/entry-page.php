<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s294-holder s294-sheetpage s294-sheetpage-doc">
    <?php echo s294_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s294-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s294_gap('Trang đang được biên soạn', S294_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
