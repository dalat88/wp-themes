<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s202-shellbox s202-folio s202-folio-doc">
    <?php echo s202_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s202-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s202_gap('Trang đang được biên soạn', S202_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
