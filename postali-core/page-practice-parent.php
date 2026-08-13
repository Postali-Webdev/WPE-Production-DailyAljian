<?php
/**
 * Template Name: Practice Parent
 * @package Postali Child
 * @author Postali LLC
**/
get_header();?>

<div class="body-container">

    <?php get_template_part('block','banner'); ?>

    <section class="main-content">
        <div class="container">
            <div class="columns">
                <div class="column-66 block">
                    <div class="toc-fact-block">            
                        <div class="accordions toc">
                            <div class="accordions_title">
                                <p>On This Page</p>
                            </div>
                            <div class="accordions_content">
                                <div class="anchor-list"></div>
                            </div>
                        </div>
                    </div>
                    <?php the_field('top_copy_block'); ?>
                </div>
                <div class="column-33 sidebar-block block">
                    <div class="sidebar-inner-block sidebar-pa">
                        <div class="sidebar-header">
                            <p class="eyebrow">
                                <?php
                                if( get_field('sidebar_menu_title') )   {
                                    the_field('sidebar_menu_title');
                                } else {
                                    echo "Practice Areas";
                                }
                                ?>
                            </p>
                        </div>

                        <div class="sidebar-menu">
                            <?php global $post;
                            $pageid = $post->post_parent;
                            ?>
                            <div class="sidebar-menu">
                                <?php
                                if( get_field('sidebar_practice_areas_menu_override') ) {
                                    $primary_nav = get_field('sidebar_practice_areas_menu');
                                    wp_nav_menu( array( 'menu' => $primary_nav ) ); 
                                } else {
                                    $children = wp_list_pages( 
                                    array(
                                        'title_li'      => '',
                                        'child_of'      => $post->ID,
                                        'echo'          => '0',
                                        'meta_key'      => 'page_title_h1',
                                        'orderby'       => 'meta_value',
                                        'order'         => 'DESC',
                                        'exclude'       => $post->ID,
                                        'depth'         => 1
                                        ) 
                                    );  ?>

                                    <?php if($children) { ?>
                                        <ul class="menu" id="menu-practice-areas-menu">
                                            <?php echo $children; ?>
                                        </ul>
                                    <?php } else {
                                        the_field('practice_area_menu','options');
                                    } ?>

                                <?php } ?>                                    
                            </div>
                            <p class="sidebar-more"><a href="/practice-areas/" title="Read more results">All Practice Areas</a></p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>    

    <section class="testimonial bg-navy">
        <div class="container">
            <div class="columns">
                <div class="column-66 center block">
                    <div class="stars"></div>
                    <?php if (get_field('full_testimonial', 'options')) : ?>
                        <p class="testimonial-body"><?php the_field('full_testimonial','options'); ?></p>
                    <?php endif; ?>
                    <?php if (get_field('testimonial_author', 'options')) : ?>
                        <p class="testimonial-name"><?php the_field('testimonial_author', 'options'); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="main-content">
        <div class="container">
            <div class="columns">
                <div class="column-66 center block">
                    <?php the_field('section_2_copy_block'); ?>
                </div>
            </div>
        </div>
    </section>

    <?php if(get_field('include_awards','options')) : ?>
        <?php get_template_part('block','awards'); ?>
    <?php endif; ?>

    <section class="main-content">
        <div class="container">
            <div class="columns">
                <div class="column-66 center block">
                    <?php the_field('section_3_copy_block'); ?>
                </div>
            </div>
        </div>
    </section>

    <section class="mid-page-cta">
        <div class="container">
            <div class="columns">
                <div class="column-66 center block">
                    <p class="eyebrow"><?php the_field('midpage_cta_eyebrow'); ?></p>
                    <h2><?php the_field('midpage_cta_title'); ?></h2>
                    <?php 
                        $midpage_contact_btn_url = get_field('midpage_cta_banner_online_form_button_url') ? get_field('midpage_cta_banner_online_form_button_url') : '/contact/'; 
                        $midpage_contact_btn_title = get_field('midpage_cta_button_label') ? get_field('midpage_cta_button_label') : 'Request A Consultation'; 
                    ?>
                    <div class="cta-row">
                        <a href="tel:<?php the_field('phone_number', 'options'); ?>" class="btn primary-dark"><?php echo get_field('midpage_cta_phone_number_title') . ' ' . get_field('phone_number', 'options'); ?></a>
                        <a href="<?php echo $midpage_contact_btn_url; ?>" class="btn secondary-dark"><?php echo $midpage_contact_btn_title; ?></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="main-content">
        <div class="container">
            <div class="columns">
                <div class="column-66 center block">
                    <?php the_field('section_4_copy_block'); ?>
                </div>
            </div>
        </div>
    </section>

    <?php get_template_part('block','cta'); ?>

</div>

<?php get_footer();?>