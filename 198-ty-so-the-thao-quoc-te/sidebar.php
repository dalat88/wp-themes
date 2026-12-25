<?php
defined('ABSPATH') || exit;
?>
<aside class="s200-flank" aria-label="Cột phụ">
    <?php
    echo s200_section('Đọc tiếp', s200_post_grid(s200_posts(5, '', 1), 's200-writings-slim'));
    dynamic_sidebar('s200-flank');
    ?>
</aside>
