<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s238-outer s238-folio s238-folio-doc">
    <?php echo s238_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s238-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s238_gap('Trang đang được biên soạn', S238_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
