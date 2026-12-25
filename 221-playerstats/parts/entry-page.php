<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s285-holder s285-folio s285-folio-doc">
    <?php echo s285_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s285-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s285_gap('Trang đang được biên soạn', S285_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
