<?php
defined('ABSPATH') || exit;
?>
<aside class="s130-beside" aria-label="Cột phụ">
    <?php
    echo s130_section('Đọc tiếp', s130_post_grid(s130_posts(5, '', 1), 's130-stories-slim'));
    dynamic_sidebar('s130-beside');
    ?>
</aside>
