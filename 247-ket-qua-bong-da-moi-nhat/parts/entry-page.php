<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s110-holder s110-folio s110-folio-doc">
    <?php echo s110_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s110-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s110_gap('Trang đang được biên soạn', S110_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
