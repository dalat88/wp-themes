<?php
defined('ABSPATH') || exit;
?>
<aside class="s104-wing" aria-label="Cột phụ">
    <?php
    echo s104_section('Đọc tiếp', s104_post_grid(s104_posts(5, '', 1), 's104-stories-slim'));
    dynamic_sidebar('s104-wing');
    ?>
</aside>
