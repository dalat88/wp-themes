<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s105-casing s105-folio s105-folio-doc">
    <?php echo s105_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s105-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s105_gap('Trang đang được biên soạn', S105_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
