<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s142-casing s142-folio s142-folio-doc">
    <?php echo s142_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s142-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s142_gap('Trang đang được biên soạn', S142_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
