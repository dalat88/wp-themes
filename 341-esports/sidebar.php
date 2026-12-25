<?php
defined('ABSPATH') || exit;
?>
<aside class="s181-lateral" aria-label="Cột phụ">
    <?php
    echo s181_section('Đọc tiếp', s181_post_grid(s181_posts(5, '', 1), 's181-writings-slim'));
    dynamic_sidebar('s181-lateral');
    ?>
</aside>
