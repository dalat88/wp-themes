<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s139-outer s139-folio s139-folio-doc">
    <?php echo s139_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s139-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s139_gap('Trang đang được biên soạn', S139_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
