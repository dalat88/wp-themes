<?php
defined('ABSPATH') || exit;

$post = get_post();
?>
<div class="s178-container s178-folio s178-folio-doc">
    <?php echo s178_page_head(get_the_title(), (string) $post->post_excerpt); ?>
    <div class="s178-prose">
        <?php
        if (trim($post->post_content) !== '') {
            the_content();
        } else {
            echo s178_gap('Trang đang được biên soạn', S178_SITE['brand'] . ' sẽ đăng nội dung trang này sau khi biên tập xong.');
        }
        ?>
    </div>
</div>
