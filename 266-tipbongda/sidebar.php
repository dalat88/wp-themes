<?php
defined('ABSPATH') || exit;
?>
<aside class="s235-sidepart" aria-label="Cột phụ">
    <?php
    echo s235_section('Đọc tiếp', s235_post_grid(s235_posts(5, '', 1), 's235-writings-slim'));
    dynamic_sidebar('s235-sidepart');
    ?>
</aside>
