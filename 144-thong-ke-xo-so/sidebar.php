<?php
defined('ABSPATH') || exit;
?>
<aside class="s157-lateral" aria-label="Cột phụ">
    <?php
    echo s157_section('Đọc tiếp', s157_post_grid(s157_posts(5, '', 1), 's157-postlist-slim'));
    dynamic_sidebar('s157-lateral');
    ?>
</aside>
