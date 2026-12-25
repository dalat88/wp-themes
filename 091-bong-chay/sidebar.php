<?php
defined('ABSPATH') || exit;
?>
<aside class="s178-lateral" aria-label="Cột phụ">
    <?php
    echo s178_section('Đọc tiếp', s178_post_grid(s178_posts(5, '', 1), 's178-postlist-slim'));
    dynamic_sidebar('s178-lateral');
    ?>
</aside>
