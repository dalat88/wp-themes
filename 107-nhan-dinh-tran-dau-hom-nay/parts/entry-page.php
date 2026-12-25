<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s136-container s136-folio s136-folio-doc">
    <?php echo s136_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s136-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s136_gap('Trang đang được biên soạn', S136_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
