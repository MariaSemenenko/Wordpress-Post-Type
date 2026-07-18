<?php
/**
 * The template for displaying all single posts.
 *
 * @package aqua
 */

get_header(); ?>

<?php the_post(); ?>
<article class="post">
    
    <h1><?php the_title(); ?></h1>
    
    <p>Дата: <?php echo get_the_date(); ?></p>

    <?php if ( has_post_thumbnail() ) : ?>
        <div>
            <?php the_post_thumbnail(); ?>
        </div>
    <?php endif; ?>

    <div>
        <?php the_content(); ?>
    </div>

</article>

<?php
get_footer();