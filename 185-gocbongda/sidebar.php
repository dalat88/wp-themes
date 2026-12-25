<?php
defined('ABSPATH') || exit;
?>
<aside class="s259-flank" aria-label="Cột phụ">
    <?php
    echo s259_section('Đọc tiếp', s259_post_grid(s259_posts(5, '', 1), 's259-writings-slim'));
    dynamic_sidebar('s259-flank');
    ?>
</aside>
