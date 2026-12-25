<?php
defined('ABSPATH') || exit;
?>
<aside class="s231-edge" aria-label="Cột phụ">
    <?php
    echo s231_section('Đọc tiếp', s231_post_grid(s231_posts(5, '', 1), 's231-articles-slim'));
    dynamic_sidebar('s231-edge');
    ?>
</aside>
