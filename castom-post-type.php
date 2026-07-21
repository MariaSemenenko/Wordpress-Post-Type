<?php
//************************* posts ***************************
//  Vacancy post type
add_action( 'init', 'register_vacancycat_post_type' );
function register_vacancycat_post_type() {

	// Категории vacancy
	register_taxonomy( 'vacancycat', [ 'vacancy' ], [
		//'label'                 => 'Категории вакансий', 
		//'labels'                => array(
			//'name'              => 'Категории вакансий',
			//'singular_name'     => 'Категория вакансий',
			//'search_items'      => 'Искать Категорию вакансий',
			//'all_items'         => 'Все Категории вакансий',
			//'parent_item'       => 'Родит. категория вакансий',
			//'parent_item_colon' => 'Родит.  категория вакансий:',
			//'edit_item'         => 'Ред. категорию вакансий',
			//'update_item'       => 'Обновить категорию вакансий',
			//'add_new_item'      => 'Добавить категорию вакансий',
			//'new_item_name'     => 'Новая категория вакансий',
			//'menu_name'         => 'Категория вакансий',
		//),
		'description'           => 'Рубрики для категории вакансий', 
		'public'                => false,
		'publicly_queryable'	=> false,
		'show_in_nav_menus'     => false, 
		'show_ui'               => false, 
		'show_tagcloud'         => false, 
		'hierarchical'          => false,
		// 'rewrite'               => array('slug'=>'vacancy', 'hierarchical'=>false, 'with_front'=>false, 'feed'=>false ),
		'rewrite'               => false,
		'show_admin_column'     => false, 
	] );

	// тип записи - вопросы - vacancy
	register_post_type( 'vacancy', [
		'label'               => 'Вакансии',
		'labels'              => array(
			'name'          => 'Вакансии',
			'singular_name' => 'Вакансия',
			'menu_name'     => 'Вакансии',
			'all_items'     => 'Все Вакансии',
			'add_new'       => 'Добавить Вакансиию',
			'add_new_item'  => 'Добавить новую Вакансиию',
			'edit'          => 'Редактировать',
			'edit_item'     => 'Редактировать Вакансиию',
			'new_item'      => 'Новая Вакансиия',
		),
		'description'         => '',
		'public'              => true,
		'publicly_queryable'  => true,
		'show_ui'             => true,
		'show_in_rest'        => false,
		'rest_base'           => '',
		'show_in_menu'        => true,
		'exclude_from_search' => false,
		'capability_type'     => 'post',
		'map_meta_cap'        => true,
		'hierarchical'        => false,
		'rewrite'             => array( 'slug'=>'vacancy', 'with_front'=>false, 'pages'=>false, 'feeds'=>false, 'feed'=>false ),
		'has_archive'         => 'vacancy',
		'query_var'           => true,
		'supports'            => array( 'title', 'editor','thumbnail' ),
		'taxonomies'          => array( 'vacancycat' ),
	] );

}

//except
function mytheme_excerpt_more( $more ) {
    return '...';
}
add_filter('excerpt_more', 'mytheme_excerpt_more');
?>