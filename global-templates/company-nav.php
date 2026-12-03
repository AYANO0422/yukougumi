<section class="companyNav">
    <div class="container">
        <ul class="companyNav__list">

            <?php
            $company_page = get_page_by_path('company');
            if ($company_page) :
                $company_children = get_pages(array(
                    'parent'      => $company_page->ID,
                    'post_status' => 'publish',
                    'sort_column' => 'menu_order',
                    'sort_order'  => 'ASC',
                ));
                $current_page_id = get_queried_object_id();
                foreach ($company_children as $child) :
                    if ($child->ID === $current_page_id) {
                        continue;
                    }
            ?>

                <li>
                    <a href="<?php echo esc_url(get_permalink($child->ID)); ?>" class="arrowLink">
                        <span class="arrowLinkText">
                            <?php echo esc_html($child->post_title); ?>
                        </span>
                        <span class="arrowLinkArrow"></span>
                    </a>
                </li>

            <?php
                endforeach;
            endif;
            ?>

        </ul>
    </div>
</section>