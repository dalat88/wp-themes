<?php
defined('ABSPATH') || exit;
?>
<aside class="s272-flank" aria-label="Cột phụ">
    <?php
    echo s272_section('Đọc tiếp', s272_post_grid(s272_posts(5, '', 1), 's272-articles-slim'));
    dynamic_sidebar('s272-flank');
    ?>
</aside>
