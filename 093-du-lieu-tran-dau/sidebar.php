<?php
defined('ABSPATH') || exit;
?>
<aside class="s196-beside" aria-label="Cột phụ">
    <?php
    echo s196_section('Đọc tiếp', s196_post_grid(s196_posts(5, '', 1), 's196-stories-slim'));
    dynamic_sidebar('s196-beside');
    ?>
</aside>
