<?php
defined('ABSPATH') || exit;
?>
<aside class="s127-beside" aria-label="Cột phụ">
    <?php
    echo s127_section('Đọc tiếp', s127_post_grid(s127_posts(5, '', 1), 's127-writings-slim'));
    dynamic_sidebar('s127-beside');
    ?>
</aside>
