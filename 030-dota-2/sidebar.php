<?php
defined('ABSPATH') || exit;
?>
<aside class="s185-flank" aria-label="Cột phụ">
    <?php
    echo s185_section('Đọc tiếp', s185_post_grid(s185_posts(5, '', 1), 's185-writings-slim'));
    dynamic_sidebar('s185-flank');
    ?>
</aside>
