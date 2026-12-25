<?php
defined('ABSPATH') || exit;
?>
<aside class="s190-sidepart" aria-label="Cột phụ">
    <?php
    echo s190_section('Đọc tiếp', s190_post_grid(s190_posts(5, '', 1), 's190-stories-slim'));
    dynamic_sidebar('s190-sidepart');
    ?>
</aside>
