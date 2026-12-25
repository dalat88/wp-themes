<?php
defined('ABSPATH') || exit;
?>
<aside class="s108-flank" aria-label="Cột phụ">
    <?php
    echo s108_section('Đọc tiếp', s108_post_grid(s108_posts(5, '', 1), 's108-pieces-slim'));
    dynamic_sidebar('s108-flank');
    ?>
</aside>
