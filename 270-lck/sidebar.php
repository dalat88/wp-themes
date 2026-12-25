<?php
defined('ABSPATH') || exit;
?>
<aside class="s183-lateral" aria-label="Cột phụ">
    <?php
    echo s183_section('Đọc tiếp', s183_post_grid(s183_posts(5, '', 1), 's183-writings-slim'));
    dynamic_sidebar('s183-lateral');
    ?>
</aside>
