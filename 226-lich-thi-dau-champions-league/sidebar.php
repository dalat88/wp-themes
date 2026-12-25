<?php
defined('ABSPATH') || exit;
?>
<aside class="s116-flank" aria-label="Cột phụ">
    <?php
    echo s116_section('Đọc tiếp', s116_post_grid(s116_posts(5, '', 1), 's116-writings-slim'));
    dynamic_sidebar('s116-flank');
    ?>
</aside>
