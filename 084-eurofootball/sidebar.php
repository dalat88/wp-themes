<?php
defined('ABSPATH') || exit;
?>
<aside class="s269-flank" aria-label="Cột phụ">
    <?php
    echo s269_section('Đọc tiếp', s269_post_grid(s269_posts(5, '', 1), 's269-writings-slim'));
    dynamic_sidebar('s269-flank');
    ?>
</aside>
