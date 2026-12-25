<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s211-envelope s211-folio s211-folio-doc">
    <?php echo s211_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s211-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s211_gap('Trang đang được biên soạn', S211_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
