<?php
/**
 * Template Name: Front Page
 * @package Postali Child
 * @author Postali LLC
**/
get_header();?>

<div class="body-container">


<?php
if (!empty(get_field('banner_background_image'))) {
    $bg_image = get_field('banner_background_image');
} else {
    $bg_image = get_field('default_background_image','options');
}

$mobile_bg_image = get_field('banner_mobile_background_image');
?>




<section class="banner" style="background-image:url('<?php echo esc_url($bg_image); ?>');">
    <div class="mobile-banner" style="background-image:url('<?php echo esc_url($mobile_bg_image); ?>');"></div>
    <div class="container">
        <div class="columns">
            <div class="column-66 block">
                <?php if (get_field('banner_headline')) : ?>
                    <h1><?php the_field('banner_headline'); ?></h1>
                <?php endif; ?>
                <?php if (get_field('banner_annotation')) : ?>
                    <p class="large"><?php the_field('banner_annotation'); ?></p>
                <?php endif; ?>
                <div class="main-contact">
                    <?php if (get_field('phone_number','options')) : ?>
                        <div class="contact-block-left">
                            <a href="tel:<?php the_field('phone_number','options'); ?>" class="btn primary-dark">
                                <?php if (get_field('banner_phone_button_label')) : ?>
                                    <?php the_field('banner_phone_button_label'); ?>
                                <?php endif; ?>
                                <?php the_field('phone_number','options'); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                    <?php if (get_field('banner_online_form_label')) : ?>
                        <div class="contact-block-right">
                            <a href="<?php echo esc_url( get_field('banner_online_form_url') ?: '/contact/' ); ?>" class="btn secondary-dark" title="<?php the_field('banner_online_form_label'); ?>">
                                <?php the_field('banner_online_form_label'); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="column-50 block">
                
            </div>
        </div>
    </div>
</section>

<section class="awards bg-navy">
    <div class="container">
        <div class="columns mobile-reverse">
            <div class="column-33 block">
                <?php if (get_field('awards_annotation')) : ?>
                    <p class="eyebrow"><?php the_field('awards_annotation'); ?></p>
                <?php endif; ?>
                <?php if (get_field('awards_copy')) : ?>
                    <p class="awards-copy"><?php the_field('awards_copy'); ?></p>
                <?php endif; ?>
            </div>
            <div class="column-66 overflow block">
                <div class="overflow-cards">
                    <?php if (have_rows('overflow_cards')) : ?>
                        <?php while (have_rows('overflow_cards')) : the_row(); ?>
                            <?php $card_icon = get_sub_field('card_icon'); ?>
                            <div class="overflow-card">
                                <?php if (!empty($card_icon)) : ?>
                                    <div class="card-icon">
                                        <?php if (is_array($card_icon)) : ?>
                                            <img src="<?php echo esc_url($card_icon['url']); ?>" alt="<?php echo esc_attr($card_icon['alt']); ?>" />
                                        <?php else : ?>
                                            <img src="<?php echo esc_url($card_icon); ?>" alt="" />
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                <?php if (get_sub_field('card_title')) : ?>
                                    <p class="card-title"><?php the_sub_field('card_title'); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="columns">
            <div class="column-full block">
                <div id="awards" class="global-awards">
                    <?php if (have_rows('awards', 'options')) : ?>
                        <?php while (have_rows('awards', 'options')) : the_row(); ?>
                            <?php $award_image = get_sub_field('award_image'); 
                            $link = get_sub_field('link'); ?>
                            <?php if (!empty($award_image)) : ?>
                                <div class="global-award">
                                    
                                    <?php if($link) : ?>
                                        <a target="_blank" href="<?php echo $link['url']; ?>" class="award-link" title="<?php echo $link['title']; ?>">
                                    <?php endif; ?>

                                    <?php if (is_array($award_image)) : ?>
                                        <img src="<?php echo esc_url($award_image['url']); ?>" alt="<?php echo esc_attr($award_image['alt']); ?>" />
                                    <?php else : ?>
                                        <img src="<?php echo esc_url($award_image); ?>" alt="" />
                                    <?php endif; ?>

                                    <?php if($link) : ?>
                                        </a>
                                    <?php endif; ?>



                                </div>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $why_hire_watermark = get_field('why_hire_watermark'); ?>
<section class="why-hire bg-navy">
    <div class="container">
        <div class="columns">
            <div class="column-50 block">
                <?php if (get_field('why_hire_headline')) : ?>
                    <h2><?php the_field('why_hire_headline'); ?></h2>
                <?php endif; ?>
                    <?php if (!empty($why_hire_watermark)) : ?>
                    <div class="watermark">
                        <?php if (is_array($why_hire_watermark)) : ?>
                            <img src="<?php echo esc_url($why_hire_watermark['url']); ?>" alt="<?php echo esc_attr($why_hire_watermark['alt']); ?>" />
                        <?php else : ?>
                            <img src="<?php echo esc_url($why_hire_watermark); ?>" alt="" />
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="column-50 block">
                <?php if (get_field('why_hire_annotation')) : ?>
                    <p class="eyebrow"><?php the_field('why_hire_annotation'); ?></p>
                <?php endif; ?>
                <?php if (get_field('why_hire_copy')) : ?>
                    <p class="why-hire-copy"><?php the_field('why_hire_copy'); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="notable-cases bg-navy">
    <div class="container">
        <div class="columns">
            <div class="column-full block notable-cases-header">
                <?php if (get_field('notable_cases_headline')) : ?>
                    <h2><?php the_field('notable_cases_headline'); ?></h2>
                <?php endif; ?>
                <div class="notable-cases-arrows">
                    <button type="button" class="notable-cases-prev" aria-label="Previous case">
                        <span class="icon-keyboard_arrow_left"></span>
                    </button>
                    <button type="button" class="notable-cases-next" aria-label="Next case">
                        <span class="icon-keyboard_arrow_right"></span>
                    </button>
                </div>
            </div>
        </div>
        <div class="columns">
            <div class="column-full block">
                <div class="notable-cases-slider">
                    <?php if (have_rows('notable_cases')) : ?>
                        <?php while (have_rows('notable_cases')) : the_row(); ?>
                            <?php
                            $case = get_sub_field('case_result');
                            if ($case) :
                                $case_id = is_object($case) ? $case->ID : (int) $case;
                                $terms = get_the_terms($case_id, 'result_category');
                                $category = (!empty($terms) && !is_wp_error($terms)) ? $terms[0]->name : '';
                                ?>
                                <div class="case-card">
                                    <div class="case-card-header">
                                        <?php if ($category) : ?>
                                            <p class="eyebrow"><?php echo esc_html($category); ?></p>
                                        <?php endif; ?>
                                        <h3 class="case-title"><?php echo esc_html(get_the_title($case_id)); ?></h3>
                                    </div>
                                    <div class="case-divider"></div>
                                    <p class="case-excerpt"><?php echo wp_kses_post(get_the_excerpt($case_id)); ?></p>
                                </div>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $about_image = get_field('about_image'); ?>
<section class="about">
    <div class="container">
        <div class="columns">
            <div class="column-50 block">
                <?php if (!empty($about_image)) : ?>
                    <div class="about-image">
                        <?php if (is_array($about_image)) : ?>
                            <img src="<?php echo esc_url($about_image['url']); ?>" alt="<?php echo esc_attr($about_image['alt']); ?>" />
                        <?php else : ?>
                            <img src="<?php echo esc_url($about_image); ?>" alt="" />
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="column-50 block">
                <?php if (get_field('about_headline')) : ?>
                    <h2><?php the_field('about_headline'); ?></h2>
                <?php endif; ?>
                <?php if (get_field('about_copy')) : ?>
                    <div class="about-copy"><?php the_field('about_copy'); ?></div>
                <?php endif; ?>
                <?php if (get_field('about_callout')) : ?>
                    <div class="about-callout">
                        <?php the_field('about_callout'); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="columns column-grid">
            <?php if (have_rows('about_columns')) : ?>
                <?php while (have_rows('about_columns')) : the_row(); ?>
                    <div class="column-33 block about-column">
                        <?php if (get_sub_field('column_title')) : ?>
                            <h3 class="about-column-title"><?php the_sub_field('column_title'); ?></h3>
                        <?php endif; ?>
                        <div class="about-column-divider"></div>
                        <?php if (get_sub_field('column_copy')) : ?>
                            <div class="about-column-copy"><?php the_sub_field('column_copy'); ?></div>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="attorneys bg-cream">
    <div class="container">
        <div class="columns">
            <div class="column-full block attorneys-header">
                <?php if (get_field('attorneys_headline')) : ?>
                    <h2><?php the_field('attorneys_headline'); ?></h2>
                <?php endif; ?>
                <div class="attorneys-arrows">
                    <button type="button" class="attorneys-prev" aria-label="Previous attorney">
                        <span class="icon-keyboard_arrow_left"></span>
                    </button>
                    <button type="button" class="attorneys-next" aria-label="Next attorney">
                        <span class="icon-keyboard_arrow_right"></span>
                    </button>
                </div>
            </div>
        </div>
        <div class="columns">
            <div class="column-full block">
                <div class="attorneys-slider">
                    <?php if (have_rows('attorneys')) : ?>
                        <?php while (have_rows('attorneys')) : the_row(); ?>
                            <?php
                            $attorney = get_sub_field('attorney');
                            if ($attorney) :
                                $attorney_id = is_object($attorney) ? $attorney->ID : (int) $attorney;
                                $first_name = get_field('first_name', $attorney_id);
                                $middle_initials = get_field('middle_initials', $attorney_id);
                                $last_name = get_field('last_name', $attorney_id);
                                $position = get_field('title', $attorney_id);
                                $headshot = get_field('attorney_headshot', $attorney_id);
                                $excerpt = get_field('excerpt', $attorney_id);
                                $full_name = trim($first_name . ' ' . (!empty($middle_initials) ? $middle_initials . ' ' : '') . $last_name);
                                $permalink = get_permalink($attorney_id);
                                ?>
                                <div class="attorney-card">
                                    <a class="attorney-photo" href="<?php echo esc_url($permalink); ?>">
                                        <?php if (!empty($headshot)) : ?>
                                            <?php if (is_array($headshot)) : ?>
                                                <img src="<?php echo esc_url($headshot['url']); ?>" alt="<?php echo esc_attr(!empty($headshot['alt']) ? $headshot['alt'] : $full_name); ?>" />
                                            <?php else : ?>
                                                <img src="<?php echo esc_url($headshot); ?>" alt="<?php echo esc_attr($full_name); ?>" />
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        <div class="attorney-photo-overlay">
                                            <?php if ($full_name) : ?>
                                                <p class="attorney-name"><?php echo esc_html($full_name); ?></p>
                                            <?php endif; ?>
                                            <?php if ($position) : ?>
                                                <p class="eyebrow attorney-position"><?php echo esc_html($position); ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </a>
                                    <div class="attorney-body">
                                        <?php if ($excerpt) : ?>
                                            <p class="attorney-excerpt"><?php echo wp_kses_post($excerpt); ?></p>
                                            <button type="button" class="attorney-read-more" aria-expanded="false">
                                                <span class="read-more-label">Read More</span>
                                                <span class="read-more-icon icon-add" aria-hidden="true"></span>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                    
                                </div>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="testimonial bg-cream">
    <div class="container">
        <div class="columns">
            <div class="column-66 center block">
                <div class="stars"></div>
                <?php if (get_field('testimonial_body')) : ?>
                    <p class="testimonial-body"><?php the_field('testimonial_body'); ?></p>
                <?php endif; ?>
                <?php if (get_field('testimonial_name')) : ?>
                    <p class="testimonial-name"><?php the_field('testimonial_name'); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="practice-areas">
    <div class="container">
        <div class="columns">
            <div class="column-66 center block practice-areas-header">
                <?php if (get_field('practice_areas_headline')) : ?>
                    <h2><?php the_field('practice_areas_headline'); ?></h2>
                <?php endif; ?>
                <?php if (get_field('practice_areas_intro')) : ?>
                    <p class="practice-areas-intro"><?php the_field('practice_areas_intro'); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <div class="columns">
            <?php if (have_rows('practice_areas')) : ?>
                <?php while (have_rows('practice_areas')) : the_row(); ?>
                    <?php
                    $card_link = get_sub_field('card_link');
                    $card_url = is_array($card_link) ? $card_link['url'] : '';
                    $card_title_attr = (is_array($card_link) && !empty($card_link['title'])) ? $card_link['title'] : '';
                    $card_target = (is_array($card_link) && !empty($card_link['target'])) ? $card_link['target'] : '';
                    ?>
                    <a class="practice-area-card"
                       href="<?php echo esc_url($card_url); ?>"
                       title="<?php echo esc_attr($card_title_attr); ?>"
                       <?php if ($card_target) : ?>target="<?php echo esc_attr($card_target); ?>"<?php endif; ?>>
                        <?php if (get_sub_field('card_title')) : ?>
                            <h3 class="practice-area-title"><?php the_sub_field('card_title'); ?></h3>
                        <?php endif; ?>
                        <div class="practice-area-divider"></div>
                        <?php if (get_sub_field('card_copy')) : ?>
                            <p class="practice-area-copy"><?php the_sub_field('card_copy'); ?></p>
                        <?php endif; ?>
                    </a>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php $areas_image = get_field('areas_image'); ?>
<section class="areas-served">
    <div class="container">
        <div class="columns">
            <div class="column-50 block">
                <?php if (!empty($areas_image)) : ?>
                    <div class="areas-image">
                        <?php if (is_array($areas_image)) : ?>
                            <img src="<?php echo esc_url($areas_image['url']); ?>" alt="<?php echo esc_attr($areas_image['alt']); ?>" />
                        <?php else : ?>
                            <img src="<?php echo esc_url($areas_image); ?>" alt="" />
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="column-50 block">
                <?php if (get_field('areas_headline')) : ?>
                    <h2><?php the_field('areas_headline'); ?></h2>
                <?php endif; ?>
                <?php if (get_field('areas_intro')) : ?>
                    <p class="areas-intro"><?php the_field('areas_intro'); ?></p>
                <?php endif; ?>
                <?php if (have_rows('areas_list')) : ?>
                    <ul class="areas-list">
                        <?php while (have_rows('areas_list')) : the_row(); ?>
                            <?php if (get_sub_field('area_name')) : ?>
                                <li><?php the_sub_field('area_name'); ?></li>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="getting-started bg-navy">
    <div class="container">
        <div class="columns">
            <div class="column-50 block">
                <?php if (get_field('getting_started_headline')) : ?>
                    <h2><?php the_field('getting_started_headline'); ?></h2>
                <?php endif; ?>
                <?php if (get_field('getting_started_copy')) : ?>
                    <div class="getting-started-copy"><?php the_field('getting_started_copy'); ?></div>
                <?php endif; ?>
                <div class="main-contact">
                    <?php if (get_field('phone_number','options')) : ?>
                        <div class="contact-block-left">
                            <a href="tel:<?php the_field('phone_number','options'); ?>" class="btn primary">
                                <?php if (get_field('getting_started_phone_label')) : ?>
                                    <?php the_field('getting_started_phone_label'); ?>
                                <?php endif; ?>
                                <?php the_field('phone_number','options'); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                    <?php if (get_field('getting_started_form_label')) : ?>
                        <div class="contact-block-right">
                            <a href="<?php echo esc_url( get_field('getting_started_form_url') ?: '/contact/' ); ?>" class="btn secondary-dark" title="<?php the_field('getting_started_form_label'); ?>">
                                <?php the_field('getting_started_form_label'); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="column-50 block">
                <?php if (have_rows('getting_started_cards')) : ?>
                    <div class="getting-started-cards">
                        <?php while (have_rows('getting_started_cards')) : the_row(); ?>
                            <div class="getting-started-card">
                                <?php if (get_sub_field('card_title')) : ?>
                                    <h3 class="card-title"><?php the_sub_field('card_title'); ?></h3>
                                <?php endif; ?>
                                <div class="card-divider"></div>
                                <?php if (get_sub_field('card_copy')) : ?>
                                    <p class="card-copy"><?php the_sub_field('card_copy'); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="faqs">
    <div class="container">
        <div class="columns">
            <div class="column-full block">
                <?php if (get_field('faqs_headline')) : ?>
                    <h2><?php the_field('faqs_headline'); ?></h2>
                <?php endif; ?>
            </div>
        </div>
        <div class="columns">
            <div class="column-full block">
                <?php if (have_rows('faqs')) : ?>
                    <div class="faqs-list">
                        <?php while (have_rows('faqs')) : the_row(); ?>
                            <div class="faq-item">
                                <?php if (get_sub_field('faq_question')) : ?>
                                    <h3 class="faq-question"><?php the_sub_field('faq_question'); ?></h3>
                                <?php endif; ?>
                                <div class="faq-divider"></div>
                                <?php if (get_sub_field('faq_answer')) : ?>
                                    <div class="faq-answer"><?php the_sub_field('faq_answer'); ?></div>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>


<?php get_template_part('block','cta'); ?>

</div><!-- #front-page -->

<?php get_footer();?>