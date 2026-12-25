<?php
defined('ABSPATH') || exit;
?>
<aside class="s284-flank" aria-label="Cột phụ">
    <?php
    echo s284_section('Đọc tiếp', s284_post_grid(s284_posts(5, '', 1), 's284-writings-slim'));
    dynamic_sidebar('s284-flank');
    ?>
</aside>
