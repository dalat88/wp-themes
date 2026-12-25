<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s235-outer s235-folio s235-folio-doc">
    <?php echo s235_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s235-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s235_gap('Trang đang được biên soạn', S235_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
