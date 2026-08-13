
<div class="sidebar-block block">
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
            <p class="sidebar-more"><a class="btn secondary-dark" href="/case-results/" title="Read more results">Read More Results</a> <span class="icon-tick-down"></span></p>
        </div>
    <?php } ?>

    <?php if(get_field('add_practice_area_menu','options')) { ?>
        <div class="sidebar-inner-block sidebar-pa">
            <div class="sidebar-header">
                <p class="eyebrow">Our Practice Areas</p>
            </div>
            <div class="sidebar-menu">
                <?php the_field('practice_area_menu','options'); ?>	
                <p class="sidebar-more"><a href="/practice-areas/" title="Read more results">All Practice Areas</a> <span class="icon-tick-down"></span></p>
            </div>
        </div>
        
    <?php } ?>

</div>
