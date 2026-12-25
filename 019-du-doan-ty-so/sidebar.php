<?php
defined('ABSPATH') || exit;
?>
<aside class="s135-edge" aria-label="Cột phụ">
    <?php
    echo s135_section('Đọc tiếp', s135_post_grid(s135_posts(5, '', 1), 's135-postlist-slim'));
    dynamic_sidebar('s135-edge');
    ?>
</aside>
