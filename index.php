<?php get_header(); ?>

     <div class="container">
		<?php
			while ( have_posts() ) :
				the_post(); ?><?php if ( has_post_thumbnail() ) : ?>
					<span><figure><a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>"><?php the_post_thumbnail(); ?></a></figure></span>
					<?php endif; ?>
					<span><?php echo get_the_date('d M Y'); ?></span><div class="blog-post-content">
                     <?php the_title( sprintf( '<h2><a href="%s">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>
                <p>
				 <?php echo wp_trim_words( get_the_excerpt(), 20, '...' ); ?>
				</p>  
               <a class="btn btn-style2" href="<?php the_permalink(); ?>"><?php _e( 'Readmore...', 'libro' ); ?></a>
            </div>
		<?php endwhile; ?>
     </div>

<?php get_footer(); ?>