<?php
defined('ABSPATH') || exit;
?>
<aside class="s103-edge" aria-label="Cột phụ">
    <?php
    echo s103_section('Đọc tiếp', s103_post_grid(s103_posts(5, '', 1), 's103-writings-slim'));
    dynamic_sidebar('s103-edge');
    ?>
</aside>
