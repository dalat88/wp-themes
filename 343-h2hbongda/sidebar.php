<?php
defined('ABSPATH') || exit;
?>
<aside class="s282-sidepart" aria-label="Cột phụ">
    <?php
    echo s282_section('Đọc tiếp', s282_post_grid(s282_posts(5, '', 1), 's282-newslist-slim'));
    dynamic_sidebar('s282-sidepart');
    ?>
</aside>
