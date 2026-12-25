<?php
defined('ABSPATH') || exit;
?>
<aside class="s232-wing" aria-label="Cột phụ">
    <?php
    echo s232_section('Đọc tiếp', s232_post_grid(s232_posts(5, '', 1), 's232-articles-slim'));
    dynamic_sidebar('s232-wing');
    ?>
</aside>
