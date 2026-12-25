<?php
defined('ABSPATH') || exit;
?>
<aside class="s276-sidepart" aria-label="Cột phụ">
    <?php
    echo s276_section('Đọc tiếp', s276_post_grid(s276_posts(5, '', 1), 's276-articles-slim'));
    dynamic_sidebar('s276-sidepart');
    ?>
</aside>
