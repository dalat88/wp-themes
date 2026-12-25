<?php
defined('ABSPATH') || exit;
?>
<aside class="s293-sidepart" aria-label="Cột phụ">
    <?php
    echo s293_section('Đọc tiếp', s293_post_grid(s293_posts(5, '', 1), 's293-pieces-slim'));
    dynamic_sidebar('s293-sidepart');
    ?>
</aside>
