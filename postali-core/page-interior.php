<?php
/**
 * Template Name: Interior
 * @package Postali Child
 * @author Postali LLC
**/
get_header();?>

<div class="body-container">

    <?php get_template_part('block','banner'); ?>

    <?php if(get_field('include_awards','options')) : ?>
        <?php get_template_part('block','awards'); ?>
    <?php endif; ?>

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
                    <?php the_content(); ?>
                </div>
                <div class="column-33 sidebar-block block">
                    <?php if(get_field('add_testimonial','options')) { ?>
                        <div class="sidebar-inner-block sidebar-testimonial">
                            <div class="stars"></div>
                            <p class="testimonial"><?php the_field('sidebar_testimonial','options'); ?></p>
                            <p class="author"><span class="icon-remove"></span><?php the_field('sidebar_testimonial_author','options'); ?></p>
                        </div>
                    <?php } ?>

                    <?php if(get_field('add_result','options')) { ?>
                        <div class="sidebar-inner-block sidebar-result">
                            <p class="eyebrow sidebar-header">Case Result</p>
                            <div class="result-block">
                                <p class="large"><?php the_field('sidebar_result_headline','options'); ?></p>
                                <p class="result"><?php the_field('sidebar_result','options'); ?></p>
                            </div>
                            <p class="sidebar-more"><a class="btn secondary-dark" href="/case-results/" title="Read more results">Read More Results</a></p>    
                        </div>
                    <?php } ?>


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
                            <?php
                                if( get_field('sidebar_practice_areas_menu_override') ) {
                                    $primary_nav = get_field('sidebar_practice_areas_menu');
                                    wp_nav_menu( array( 'menu' => $primary_nav ) ); 
                                } else { 
                                    if( $post->post_parent ) {
                                        $children = wp_list_pages( 
                                            array(
                                                'title_li'      => '',
                                                'child_of'      => $post->post_parent,
                                                'echo'          => '0',
                                                'meta_key'      => 'page_title_h1',
                                                'orderby'       => 'meta_value',
                                                'order'         => 'DESC',
                                                'exclude'       => $post->ID
                                            ) 
                                        );
                                    } else {
                                        $children = wp_list_pages( 
                                            array(
                                                'title_li'      => '',
                                                'child_of'      => $post->ID,
                                                'echo'          => '0',
                                                'meta_key'      => 'page_title_h1',
                                                'orderby'       => 'meta_value',
                                                'order'         => 'DESC',
                                                'exclude'       => $post->ID
                                            ) 
                                        );
                                    }


                                    if ($children) { 
                                        global $post;
                                        $pageid = $post->post_parent; ?>
                                            <ul class="menu" id="menu-practice-areas-menu">
                                                <?php echo $children; ?>
                                            </ul>
                                    <?php } else { ?>
                                        <?php the_field('practice_area_menu','options'); ?>	                                        
                                    <?php } 
                                } ?>
                                <p class="sidebar-more"><a href="/practice-areas/" title="Read more results">All Practice Areas</a></p>
                        </div>                        
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php get_template_part('block','cta'); ?>
    
</div>

<?php get_footer();?>