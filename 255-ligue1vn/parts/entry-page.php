<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s267-holder s267-folio s267-folio-doc">
    <?php echo s267_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s267-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s267_gap('Trang đang được biên soạn', S267_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
