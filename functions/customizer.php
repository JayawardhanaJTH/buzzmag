<?php

/*	
*	BuzzMag Customizer
*	---------------------
*/


function buzzmag_customizer( $wp_customize ) {
// Settings, Sections, and Controls are defined here

	$layouts = array(
    	'grid'             => esc_html__('Grid 2 Columns', 'buzzmag'),
    	'grid_sidebar'     => esc_html__('Grid 2 Columns & Sidebar', 'buzzmag'),
    	'grid_col_3'       => esc_html__('Grid 3 Columns', 'buzzmag'),
    	'list'             => esc_html__('List Full Width', 'buzzmag'), 
    	'list_sidebar'     => esc_html__('List & Sidebar', 'buzzmag'),  
    	'masonry'          => esc_html__('Masonry 2 Columns', 'buzzmag'),  	
    	'masonry_sidebar'  => esc_html__('Masonry 2 Columns & Sidebar', 'buzzmag'),
    	'masonry_col_3'    => esc_html__('Masonry 3 Columns', 'buzzmag'),
    	'standard'         => esc_html__('Standard', 'buzzmag'),
    	'standard_sidebar' => esc_html__('Standard & Sidebar', 'buzzmag')
    );

    $featured = array(
    	'none'   => esc_html__( 'No Featured Posts', 'buzzmag' ),
    	'1post'  => esc_html__( '1 Post', 'buzzmag' ),
    	'4posts' => esc_html__( '4 Posts', 'buzzmag' ),
    	'5posts' => esc_html__( '5 Posts', 'buzzmag' ),
    	'6posts' => esc_html__( '6 Posts', 'buzzmag' ),
    );

	// General Settings Section
	$wp_customize->add_section( 'general_settings' , array(
	    'title'       => esc_html__( 'General Settings', 'buzzmag' ),
	    'priority'    => 30,
	) );

		// Sidebar Position
		$wp_customize->add_setting( 'sidebar_position', array(
	        'default'  => 'right',
	        'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'sidebar_position', array(
	    	'type'     => 'select',
	        'label'    => esc_html__( 'Sidebar Position', 'buzzmag' ),
	        'section'  => 'general_settings',
	        'priority' => 1,
	        'choices'  => array(
	        	'right' => 'Right',
	        	'left' => 'Left',
		        ),
        ) );

        // Disable Sticky Sidebar
		$wp_customize->add_setting( 'disable_sticky_sidebar', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'disable_sticky_sidebar', array(
			'label'    => esc_html__( 'Disable Smart Sticky Sidebar Option', 'buzzmag' ),
			'section'  => 'general_settings',
			'type'     => 'checkbox',
			'priority' => 2,
		) );

        // Hide Sidebar in Posts
		$wp_customize->add_setting( 'hide_sidebar_post', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'hide_sidebar_post', array(
			'label'    => esc_html__( 'Hide Sidebar in Posts', 'buzzmag' ),
			'section'  => 'general_settings',
			'type'     => 'checkbox',
			'priority' => 3,
		) );

		// Hide Sidebar in Pages
		$wp_customize->add_setting( 'hide_sidebar_page', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'hide_sidebar_page', array(
			'label'    => esc_html__( 'Hide Sidebar in Pages', 'buzzmag' ),
			'section'  => 'general_settings',
			'type'     => 'checkbox',
			'priority' => 4,
		) );

		// Activate Infinite Scroll
		$wp_customize->add_setting( 'infinite_scroll', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'infinite_scroll', array(
			'label'    => esc_html__( 'Activate Infinite Scroll', 'buzzmag' ),
			'section'  => 'general_settings',
			'type'     => 'checkbox',
			'priority' => 5,
		) );

		// Tranding Posts Date
        $wp_customize->add_setting( 'trending_date', array(
	        'default'  => '30',
	        'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'trending_date', array(
	    	'type'     => 'number',
	        'label'    => esc_html__( 'Display trending posts for last:', 'buzzmag' ),
	        'description' => esc_html__( 'Value must be in days. Ex: Most viewed posts published in last 30 days.', 'buzzmag' ),
	        'section'  => 'general_settings',
	        'priority' => 6,
	        'input_attrs' => array(
	            'min' => '1', 'step' => '1', 'max' => '10000',
			),
        ) );

        // Category Archive layout
		$wp_customize->add_setting( 'category_layout', array(
			'default'           => 'grid_sidebar',
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'category_layout', array(
			'type'     => 'select',
			'label'    => esc_html__( 'Categories Archive Layout', 'buzzmag' ),
			'section'  => 'general_settings',			
			'priority' => 7,
			'choices'  => $layouts,
        ) );


        // Author layout
		$wp_customize->add_setting( 'author_layout', array(
			'default'           => 'grid_sidebar',
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'author_layout', array(
			'type'     => 'select',
			'label'    => esc_html__( 'Author Archive Layout', 'buzzmag' ),
			'section'  => 'general_settings',
			'priority' => 8,
			'choices'  => $layouts,
        ) );


        // Search layout
		$wp_customize->add_setting( 'search_layout', array(
			'default'           => 'grid_sidebar',
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'search_layout', array(
			'type'     => 'select',
			'label'    => esc_html__( 'Search Results Layout', 'buzzmag' ),
			'section'  => 'general_settings',
			'priority' => 9,
			'choices'  => $layouts,
        ) );

        // Other Archive layout
		$wp_customize->add_setting( 'archive_layout', array(
			'default'           => 'grid_sidebar',
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'archive_layout', array(
			'type'     => 'select',
			'label'    => esc_html__( 'Tags & Other Archives Layout', 'buzzmag' ),
			'section'  => 'general_settings',
			'priority' => 10,
			'choices'  => $layouts,
        ) );


		// WooCommerce
        if ( class_exists( 'WooCommerce' ) ) {

	        // WooCommerce Shop Layout
			$wp_customize->add_setting( 'shop_layout', array(
				'default'           => 'grid_sidebar',
				'sanitize_callback' => 'sanitize_text_field',
			) );

			$wp_customize->add_control( 'shop_layout', array(
				'type'     => 'select',
				'label'    => esc_html__( 'WooCommerce Shop & Archives Layout', 'buzzmag' ),
				'section'  => 'general_settings',
				'priority' => 11,
				'choices'  => array(
					'grid_sidebar' => esc_html__( 'Grid 3 Columns & Sidebar', 'buzzmag' ),
					'grid' => esc_html__( 'Grid 4 Columns', 'buzzmag' ),
				),
	        ) );

	        // Hide Sidebar in Product
			$wp_customize->add_setting( 'hide_sidebar_product', array(
				'sanitize_callback' => 'sanitize_text_field',
			) );

			$wp_customize->add_control( 'hide_sidebar_product', array(
				'label'    => esc_html__( 'Hide Sidebar in Product Page', 'buzzmag' ),
				'section'  => 'general_settings',
				'type'     => 'checkbox',
				'priority' => 12,
			) );

		}

//.............................. End General Settings Section

// Header Settings Section
	$wp_customize->add_section( 'header_settings' , array(
	    'title'       => esc_html__( 'Header Settings', 'buzzmag' ),
	    'priority'    => 35,
	) );

		// Logo
		$wp_customize->add_setting( 'logo', array(
			'sanitize_callback' => 'esc_url_raw',
		) );

		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'logo', array(
		    'label'    => esc_html__( 'Logo', 'buzzmag' ),
		    'description' => esc_html__( 'Add logo to display logo and dark mode logo.', 'buzzmag' ),
		    'section'  => 'header_settings',
		    'priority' => 1,
		) ) );

		// Logo Dark Mode
		$wp_customize->add_setting( 'logo_dark', array(
			'sanitize_callback' => 'esc_url_raw',
		) );

		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'logo_dark', array(
		    'label'    => esc_html__( 'Dark Mode Logo', 'buzzmag' ),
		    'section'  => 'header_settings',
		    'priority' => 2,
		) ) );

		// Disable Dark Mode
		$wp_customize->add_setting( 'dark_mode', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'dark_mode', array(
			'label'    => esc_html__( 'Disable Dark Mode', 'buzzmag' ),
			'section'  => 'header_settings',
			'type'     => 'checkbox',
			'priority' => 3,
		) );

		// Set Dark Mode As default Mode
		$wp_customize->add_setting( 'dark_mode_default', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'dark_mode_default', array(
			'label'    => esc_html__( 'Set Dark Mode As Default Mode', 'buzzmag' ),
			'section'  => 'header_settings',
			'type'     => 'checkbox',
			'priority' => 4,
		) );

		// Disable Fixed header
		$wp_customize->add_setting( 'fixed_header', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'fixed_header', array(
			'label'    => esc_html__( 'Disable Fixed Header', 'buzzmag' ),
			'section'  => 'header_settings',
			'type'     => 'checkbox',
			'priority' => 5,
		) );

		// Hide Social Icons
		$wp_customize->add_setting( 'header_drawer', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'header_drawer', array(
			'label'    => esc_html__( 'Hide Drawer on Desktop', 'buzzmag' ),
			'section'  => 'header_settings',
			'type'     => 'checkbox',
			'priority' => 6,
		) );

		// Hide Social Icons
		$wp_customize->add_setting( 'header_social', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'header_social', array(
			'label'    => esc_html__( 'Hide Social Icons', 'buzzmag' ),
			'section'  => 'header_settings',
			'type'     => 'checkbox',
			'priority' => 7,
		) );

		// Hide Search
		$wp_customize->add_setting( 'header_search', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'header_search', array(
			'label'    => esc_html__( 'Hide Search', 'buzzmag' ),
			'section'  => 'header_settings',
			'type'     => 'checkbox',
			'priority' => 8,
		) );

		// WooCommerce
        if ( class_exists( 'WooCommerce' ) ) {
        	// Hide Cart Icon
			$wp_customize->add_setting( 'header_cart', array(
				'sanitize_callback' => 'sanitize_text_field',
			) );

			$wp_customize->add_control( 'header_cart', array(
				'label'    => esc_html__( 'Hide WooCommerce Cart Icon', 'buzzmag' ),
				'section'  => 'header_settings',
				'type'     => 'checkbox',
				'priority' => 9,
			) );

			// Hide Account Icon
			$wp_customize->add_setting( 'header_account', array(
				'sanitize_callback' => 'sanitize_text_field',
			) );

			$wp_customize->add_control( 'header_account', array(
				'label'    => esc_html__( 'Hide WooCommerce Account Icon', 'buzzmag' ),
				'section'  => 'header_settings',
				'type'     => 'checkbox',
				'priority' => 10,
			) );
        }


//.............................. End Header Settings Section


// Home Settings Section
	$wp_customize->add_section( 'home_settings' , array(
	    'title'       => esc_html__( 'Home Settings', 'buzzmag' ),
	    'priority'    => 40,
	) );

		// Home layout
		$wp_customize->add_setting( 'home_layout', array(
			'default'           => 'grid_sidebar',
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'home_layout', array(
			'type'     => 'select',
			'label'    => esc_html__( 'Home Layout', 'buzzmag' ),
			'section'  => 'home_settings',			
			'priority' => 1,
			'choices'  => $layouts,
        ) );

		// Featured Posts Layout
		$wp_customize->add_setting( 'featured_style', array(
			'default'           => '6posts',
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'featured_style', array(			
			'type'     => 'select',
			'label'    => esc_html__( 'Featured Posts Layout', 'buzzmag' ),
			'section'  => 'home_settings',
			'priority' => 2,
			'choices'  => $featured,
		) );

		// Featured Categories Slugs
		$wp_customize->add_setting( 'featured_cats', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'featured_cats', array(
			'label'       => esc_html__( 'Featured Categories Slugs', 'buzzmag' ),
			'description' => esc_html__( 'Split category slugs by ",". Example: cats,dogs,horses...etc.', 'buzzmag' ),
			'section'     => 'home_settings',
			'type'        => 'text',
			'priority'    => 4,
		) );

		// Hide Trending Posts
		$wp_customize->add_setting( 'hide_trending', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'hide_trending', array(
			'label'    => esc_html__( 'Hide Trending Posts', 'buzzmag' ),
			'description' => esc_html__( 'Hide trending tab and posts from home.', 'buzzmag' ),
			'section'  => 'home_settings',
			'type'     => 'checkbox',
			'priority' => 5,
		) );

		// Hide Audio Posts
		$wp_customize->add_setting( 'hide_audio', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'hide_audio', array(
			'label'    => esc_html__( 'Hide Audios Posts', 'buzzmag' ),
			'description' => esc_html__( 'Hide Audios tab and posts from homepage.', 'buzzmag' ),
			'section'  => 'home_settings',
			'type'     => 'checkbox',
			'priority' => 6,
		) );

		// Hide Video Posts
		$wp_customize->add_setting( 'hide_video', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'hide_video', array(
			'label'    => esc_html__( 'Hide Videos Posts', 'buzzmag' ),
			'description' => esc_html__( 'Hide Videos tab and posts from homepage.', 'buzzmag' ),
			'section'  => 'home_settings',
			'type'     => 'checkbox',
			'priority' => 7,
		) );

		// Hide Gallery Posts
		$wp_customize->add_setting( 'hide_gallery', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'hide_gallery', array(
			'label'    => esc_html__( 'Hide Galleries Posts', 'buzzmag' ),
			'description' => esc_html__( 'Hide Galleries tab and posts from homepage.', 'buzzmag' ),
			'section'  => 'home_settings',
			'type'     => 'checkbox',
			'priority' => 8,
		) );

		// Disable Smart sticky tabs
		$wp_customize->add_setting( 'sticky_tabs', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'sticky_tabs', array(
			'label'    => esc_html__( 'Disable Smart Sticky Tabs', 'buzzmag' ),
			'section'  => 'home_settings',
			'type'     => 'checkbox',
			'priority' => 9,
		) );

		// Home Ad
		$wp_customize->add_setting( 'home_ad', array(
			'default'   => '<a href="#" target="_blank"><img src="' . fl_theme_path . '/img/ad.jpg"></a>',
			'sanitize_callback' => 'buzzmag_textarea_sanitize',
		) );

		$wp_customize->add_control( 'home_ad', array(
			'label'     => esc_html__( 'Homepage Ad', 'buzzmag' ),
			'description' => esc_html__( 'Ad display after featured posts in homepage. Keep it empty if you want to hide it.', 'buzzmag' ),
			'section'   => 'home_settings',
			'type'      => 'textarea',
			'priority'  => 10,
		) );

// .............................. End Home Section


// Post Settings Section
	$wp_customize->add_section( 'post_settings' , array(
	    'title'       => esc_html__( 'Post Settings', 'buzzmag' ),
	    'priority'    => 45,
	) );

		// Related Posts Type
		$wp_customize->add_setting( 'related_type', array(
	        'default'  => 'tags',
	        'sanitize_callback' => 'sanitize_text_field',
        ) );

		$wp_customize->add_control( 'related_type', array(
	    	'type'     => 'select',
	        'label'    => esc_html__( 'Related Posts Type', 'buzzmag' ),
	        'section'  => 'post_settings',
	        'priority' => 1,
	        'choices'  => array(
	        	'tags' => esc_html__( 'Based On Tags', 'buzzmag' ),
	        	'category' => esc_html__( 'From Same Category', 'buzzmag' ),
	        ),
        ) );

        // Editor Picks Categories Slugs
		$wp_customize->add_setting( 'editor_cats', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'editor_cats', array(
			'label'       => esc_html__( 'Editor Picks Categories Slugs', 'buzzmag' ),
			'description' => esc_html__( 'Split category slugs by ",". Example: cats,dogs,horses...etc.', 'buzzmag' ),
			'section'     => 'post_settings',
			'type'        => 'text',
			'priority'    => 2,
		) );

		// Hide Author Section
		$wp_customize->add_setting( 'hide_author_box', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'hide_author_box', array(
			'label'    => 'Hide Author Section',
			'section'  => 'post_settings',
			'type'     => 'checkbox',
			'priority' => 3,
		));

		// Hide Related Posts
		$wp_customize->add_setting( 'hide_related_box', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'hide_related_box', array(
			'label'    => esc_html__( 'Hide Related Posts', 'buzzmag' ),
			'section'  => 'post_settings',
			'type'     => 'checkbox',
			'priority' => 4,
		));

		// Hide Editor Picks
		$wp_customize->add_setting( 'hide_editorpicks_box', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'hide_editorpicks_box', array(
			'label'    => esc_html__( 'Hide Editor Picks Section', 'buzzmag' ),
			'section'  => 'post_settings',
			'type'     => 'checkbox',
			'priority' => 5,
		) );

		// Hide Author
		$wp_customize->add_setting( 'hide_meta_author', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'hide_meta_author', array(
			'label'    => esc_html__( 'Hide Author Meta', 'buzzmag' ),
			'section'  => 'post_settings',
			'type'     => 'checkbox',
			'priority' => 6,
		));

		// Hide Date
		$wp_customize->add_setting( 'hide_meta_date', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'hide_meta_date', array(
			'label'    => esc_html__( 'Hide Date Meta', 'buzzmag' ),
			'section'  => 'post_settings',
			'type'     => 'checkbox',
			'priority' => 7,
		));

		// Hide Meta Views
		$wp_customize->add_setting( 'hide_meta_views', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'hide_meta_views', array(
			'label'    => esc_html__( 'Hide Views Meta', 'buzzmag' ),
			'section'  => 'post_settings',
			'type'     => 'checkbox',
			'priority' => 8,
		) );

		// Hide Tags
		$wp_customize->add_setting( 'hide_meta_tags', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'hide_meta_tags', array(
			'label'    => esc_html__( 'Hide Tags Meta', 'buzzmag' ),
			'section'  => 'post_settings',
			'type'     => 'checkbox',
			'priority' => 9,
		));

		// Hide Comments
		$wp_customize->add_setting( 'hide_meta_comments', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'hide_meta_comments', array(
			'label'    => esc_html__( 'Hide Comments Meta', 'buzzmag' ),
			'section'  => 'post_settings',
			'type'     => 'checkbox',
			'priority' => 10,
		));

		// Post Ad
		$wp_customize->add_setting( 'post_ad', array(
			'default'   => '<a href="#" target="_blank"><img src="' . fl_theme_path . '/img/ad.jpg"></a>',
			'sanitize_callback' => 'buzzmag_textarea_sanitize',
		) );

		$wp_customize->add_control( 'post_ad', array(
			'label'     => esc_html__( 'Post Ad', 'buzzmag' ),
			'description' => esc_html__( 'Ad display after article in all posts. Keep it empty if you want to hide it.', 'buzzmag' ),
			'section'   => 'post_settings',
			'type'      => 'textarea',
			'priority'  => 11,
		) );
		
//.............................. End Post Settings Section

// Footer Settings Section
	$wp_customize->add_section( 'footer_settings' , array(
    'title'       => esc_html__( 'Footer Settings', 'buzzmag' ),
    'priority'    => 50,
	) );

		// Hide Footer Widgets
		$wp_customize->add_setting( 'hide_footer_widgets', array(
			'sanitize_callback' => 'sanitize_text_field',
		) );

		$wp_customize->add_control( 'hide_footer_widgets', array(
			'label'    => esc_html__( 'Hide Footer Widgets', 'buzzmag' ),
			'section'  => 'footer_settings',
			'type'     => 'checkbox',
			'priority' => 1,
		));

		// Copyrights
		$wp_customize->add_setting( 'copyrights', array(
			'default'   => esc_html('© ') . esc_html( date('Y') ) . ' ' . esc_html( get_bloginfo( 'name', 'display' ) ) . '. ' . esc_html__( 'සියලුම හිමිකම් ඇවිරිණි (All Rights Reserved).', 'buzzmag' ),
			'sanitize_callback' => 'buzzmag_textarea_sanitize',
		) );

		$wp_customize->add_control( 'copyrights', array(
			'label'     => esc_html__( 'Copyrights', 'buzzmag' ),
			'section'   => 'footer_settings',
			'type'      => 'textarea',
			'priority'  => 2,
		) );

		// Footer Ad
		$wp_customize->add_setting( 'footer_ad', array(
			'default'   => '<a href="#" target="_blank"><img src="' . fl_theme_path . '/img/ad.jpg"></a>',
			'sanitize_callback' => 'buzzmag_textarea_sanitize',
		) );

		$wp_customize->add_control( 'footer_ad', array(
			'label'     => esc_html__( 'Footer Ad', 'buzzmag' ),
			'description' => esc_html__( 'Ad display before footer in all pages. Keep it empty if you want to hide it.', 'buzzmag' ),
			'section'   => 'footer_settings',
			'type'      => 'textarea',
			'priority'  => 3,
		) );

//.............................. End Footer Settings Section


	// Colors: General
	$wp_customize->add_section( 'colors_general' , array(
	    'title'       => esc_html__( 'Colors: General', 'buzzmag' ),
	    'priority'    => 55,
	) );

		// Accent Color
		$wp_customize->add_setting( 'accent_color', array(
			'default'  => '#ed0e28',
			'sanitize_callback' => 'sanitize_hex_color',
		) );

		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'accent_color', array(
			'label'    => esc_html__( 'Accent Color', 'buzzmag' ),
			'section'  => 'colors_general',
			'priority' => 1,
		) ) );

		// Body Background Color
		$wp_customize->add_setting( 'body_bg', array(
			'default'  => '#ffffff',
			'sanitize_callback' => 'sanitize_hex_color',
		) );

		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'body_bg', array(
			'label'    => esc_html__( 'Body Background Color', 'buzzmag' ),
			'section'  => 'colors_general',
			'priority' => 2,
		) ) );

		// Content Text Color
		$wp_customize->add_setting( 'content_color', array(
			'default' => '#444444',
			'sanitize_callback' => 'sanitize_hex_color',
		) );

		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'content_color', array(
			'label'    => esc_html__( 'Content Text Color', 'buzzmag' ),
			'section'  => 'colors_general',
			'priority' => 3,
		) ) );


		// Headings Text Color
		$wp_customize->add_setting( 'headings_color', array(
			'default' => '#111111',
			'sanitize_callback' => 'sanitize_hex_color',
		) );

		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'headings_color', array(
			'label'    => esc_html__( 'Headings Text Color', 'buzzmag' ),
			'section'  => 'colors_general',
			'priority' => 4,
		) ) );


		// Meta Text Color
		$wp_customize->add_setting( 'meta_color', array(
			'default' => '#777777',
			'sanitize_callback' => 'sanitize_hex_color',
		) );

		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'meta_color', array(
			'label'    => esc_html__( 'Meta Text Color', 'buzzmag' ),
			'section'  => 'colors_general',
			'priority' => 5,
		) ) );


		// Buttons Background Color
		$wp_customize->add_setting( 'buttons_bg', array(
			'default' => '#111111',
			'sanitize_callback' => 'sanitize_hex_color',
		) );

		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'buttons_bg', array(
			'label'    => esc_html__( 'Buttons Background Color', 'buzzmag' ),
			'section'  => 'colors_general',
			'priority' => 6,
		) ) );

//.............................. End Colors: General Section


	// Colors: Header
	$wp_customize->add_section( 'colors_header' , array(
	    'title'       => esc_html__( 'Colors: Header', 'buzzmag' ),
	    'priority'    => 60,
	) );

		// Header Background Color
		$wp_customize->add_setting( 'header_bg', array(
			'default'   => '#ffffff',
			'sanitize_callback' => 'sanitize_hex_color',
		) );

		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'header_bg', array(
			'label'    => esc_html__( 'Header Background Color', 'buzzmag' ),
			'section'  => 'colors_header',
			'priority' => 1,
		) ) );

		// Header Text Color
		$wp_customize->add_setting( 'header_color', array(
			'default'   => '#111111',
			'sanitize_callback' => 'sanitize_hex_color',
		) );

		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'header_color', array(
			'label'    => esc_html__( 'Header Text Color', 'buzzmag' ),
			'section'  => 'colors_header',
			'priority' => 2,
		) ) );

		// Submenu & Drawer Background Color
		$wp_customize->add_setting( 'submenu_bg', array(
			'default'   => '#ffffff',
			'sanitize_callback' => 'sanitize_hex_color',
		) );

		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'submenu_bg', array(
			'label'    => esc_html__( 'Submenu & Drawer Background', 'buzzmag' ),
			'section'  => 'colors_header',
			'priority' => 3,
		) ) );

		// Submenu & Drawer Text Color
		$wp_customize->add_setting( 'submenu_color', array(
			'default'   => '#111111',
			'sanitize_callback' => 'sanitize_hex_color',
		) );

		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'submenu_color', array(
			'label'    => esc_html__( 'Submenu & Drawer Text Color', 'buzzmag' ),
			'section'  => 'colors_header',
			'priority' => 4,
		) ) );

//.............................. End Colors: Header

	// Colors: Footer
	$wp_customize->add_section( 'colors_footer' , array(
	    'title'       => esc_html__( 'Colors: Footer', 'buzzmag' ),
	    'priority'    => 65,
	) );

		// Footer Background Color
		$wp_customize->add_setting( 'footer_bg', array(
			'default'   => '#111111',
			'sanitize_callback' => 'sanitize_hex_color',
		) );

		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer_bg', array(
			'label'    => esc_html__( 'Footer Background Color', 'buzzmag' ),
			'section'  => 'colors_footer',
			'priority' => 1,
		) ) );


		// Footer Text Color
		$wp_customize->add_setting( 'footer_color', array(
			'default'   => '#777777',
			'sanitize_callback' => 'sanitize_hex_color',
		) );

		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer_color', array(
			'label'    => esc_html__( 'Footer Text Color', 'buzzmag' ),
			'section'  => 'colors_footer',
			'priority' => 2,
		) ) );


		// Footer Headings Text Color
		$wp_customize->add_setting( 'footer_headings_color', array(
			'default'   => '#ffffff',
			'sanitize_callback' => 'sanitize_hex_color',
		) );

		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer_headings_color', array(
			'label'    => esc_html__( 'Footer Headings Text Color', 'buzzmag' ),
			'section'  => 'colors_footer',
			'priority' => 3,
		) ) );

//.............................. End Colors: Footer

	// Typography Section
	$wp_customize->add_section( 'typography' , array(
	    'title'       => esc_html__( 'Typography', 'buzzmag' ),
	    'priority'    => 70,
	) );

        // Headings Font Family
        $wp_customize->add_setting( 'headings_font', array(
	        'default'  => 'Montserrat',
	        'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'headings_font', array(
	    	'type'     => 'text',
	        'label'    => esc_html__( 'Headings Font Family', 'buzzmag' ),
	        'description' => esc_html__( 'Got to Google Fonts (https://fonts.google.com). Copy selected font name and paste it here.', 'buzzmag' ),
	        'section'  => 'typography',
	        'priority' => 1,
        ) );


        // Headings Font Weight
        $wp_customize->add_setting( 'headings_font_weight', array(
	        'default'  => '700',
	        'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'headings_font_weight', array(
	    	'type'     => 'select',
	        'label'    => esc_html__( 'Headings Font Weight', 'buzzmag' ),
	        'section'  => 'typography',
	        'priority' => 2,
	        'choices'  => array(
	        	'400' => 'Normal',
	        	'700' => 'Bold',
	        ),
        ) );

    
		// Content Font Family
        $wp_customize->add_setting( 'body_font', array(
	        'default'  => 'Roboto',
	        'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'body_font', array(
	    	'type'     => 'text',
	        'label'    => esc_html__( 'Body Font Family', 'buzzmag' ),
	        'description' => esc_html__( 'Got to Google Fonts (https://fonts.google.com). Copy selected font name and paste it here.', 'buzzmag' ),
	        'section'  => 'typography',
	        'priority' => 3,
        ) );
        

        // Body Text Font Size
        $wp_customize->add_setting( 'body_font_size', array(
	        'default'  => '16',
	        'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'body_font_size', array(
	    	'type'     => 'text',
	        'label'    => esc_html__( 'Body Text Font Size', 'buzzmag' ),
	        'description' => esc_html__( 'Headings and all other typography elements are based on body font. When you increase body font all other typography elements increase with the same ratio.', 'buzzmag' ),
	        'section'  => 'typography',
	        'priority' => 4,
        ) );
//.............................. End Typography Section

    // Social Media
	$wp_customize->add_section( 'social' , array(
	    'title'       => esc_html__( 'Social Media (Header)', 'buzzmag' ),
	    'priority'    => 75,
		'description' => esc_html__( 'Add social media URLs. Icon will not display if left blank.', 'buzzmag' ),
	) );

		// Twitter
        $wp_customize->add_setting( 'twitter', array(
	        'default'  => '',
	        'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'twitter', array(
	    	'type'     => 'text',
	        'label'    => esc_html__( 'Twitter', 'buzzmag' ),
	        'section'  => 'social',
	        'priority' => 1,
        ) );

        // Facebook
        $wp_customize->add_setting( 'facebook', array(
	        'default'  => '',
	        'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'facebook', array(
	    	'type'     => 'text',
	        'label'    => esc_html__( 'Facebook', 'buzzmag' ),
	        'section'  => 'social',
	        'priority' => 2,
        ) );

        // Instagram
        $wp_customize->add_setting( 'instagram', array(
	        'default'  => '',
	        'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'instagram', array(
	    	'type'     => 'text',
	        'label'    => esc_html__( 'Instagram', 'buzzmag' ),
	        'section'  => 'social',
	        'priority' => 3,
        ) );

        // Vimeo
        $wp_customize->add_setting( 'vimeo', array(
	        'default'  => '',
	        'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'vimeo', array(
	    	'type'     => 'text',
	        'label'    => esc_html__( 'Vimeo', 'buzzmag' ),
	        'section'  => 'social',
	        'priority' => 4,
        ) );

        // Youtube
        $wp_customize->add_setting( 'youtube', array(
	        'default'  => '',
	        'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'youtube', array(
	    	'type'     => 'text',
	        'label'    => esc_html__( 'Youtube', 'buzzmag' ),
	        'section'  => 'social',
	        'priority' => 5,
        ) );

        // Soundcloud
        $wp_customize->add_setting( 'soundcloud', array(
	        'default'  => '',
	        'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'soundcloud', array(
	    	'type'     => 'text',
	        'label'    => esc_html__( 'Soundcloud', 'buzzmag' ),
	        'section'  => 'social',
	        'priority' => 6,
        ) );

        // Dribbble
        $wp_customize->add_setting( 'dribbble', array(
	        'default'  => '',
	        'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'dribbble', array(
	    	'type'     => 'text',
	        'label'    => esc_html__( 'Dribbble', 'buzzmag' ),
	        'section'  => 'social',
	        'priority' => 7,
        ) );

        // Pinterest
        $wp_customize->add_setting( 'pinterest', array(
	        'default'  => '',
	        'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'pinterest', array(
	    	'type'     => 'text',
	        'label'    => esc_html__( 'Pinterest', 'buzzmag' ),
	        'section'  => 'social',
	        'priority' => 8,
        ) );

        // Linkedin
        $wp_customize->add_setting( 'linkedin', array(
	        'default'  => '',
	        'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'linkedin', array(
	    	'type'     => 'text',
	        'label'    => esc_html__( 'Linkedin', 'buzzmag' ),
	        'section'  => 'social',
	        'priority' => 9,
        ) );

        // VK
        $wp_customize->add_setting( 'vk', array(
	        'default'  => '',
	        'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'vk', array(
	    	'type'     => 'text',
	        'label'    => esc_html__( 'VK', 'buzzmag' ),
	        'section'  => 'social',
	        'priority' => 10,
        ) );

        // Behance
        $wp_customize->add_setting( 'behance', array(
	        'default'  => '',
	        'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'behance', array(
	    	'type'     => 'text',
	        'label'    => esc_html__( 'Behance', 'buzzmag' ),
	        'section'  => 'social',
	        'priority' => 11,
        ) );

        // Flickr
        $wp_customize->add_setting( 'flickr', array(
	        'default'  => '',
	        'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'flickr', array(
	    	'type'     => 'text',
	        'label'    => esc_html__( 'Flickr', 'buzzmag' ),
	        'section'  => 'social',
	        'priority' => 12,
        ) );

        // Mail
        $wp_customize->add_setting( 'mail', array(
	        'default'  => '',
	        'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'mail', array(
	    	'type'     => 'text',
	        'label'    => esc_html__( 'E-mail', 'buzzmag' ),
	        'section'  => 'social',
	        'priority' => 13,
        ) );

        // RSS
        $wp_customize->add_setting( 'rss', array(
	        'default'  => '',
	        'sanitize_callback' => 'sanitize_text_field',
        ) );

        $wp_customize->add_control( 'rss', array(
	    	'type'     => 'text',
	        'label'    => esc_html__( 'RSS', 'buzzmag' ),
	        'section'  => 'social',
	        'priority' => 14,
        ) );
//.............................. End Social Media Section

	// =========================================================================
	// 3D News & Sri Lankan Portal Settings
	// =========================================================================
	$wp_customize->add_section( 'rebrand_3d_settings' , array(
	    'title'       => esc_html__( '3D News Portal Settings', 'buzzmag' ),
	    'priority'    => 42,
		'description' => esc_html__( 'Configure Category mappings, Video channels, Cartoon of the day, and WhatsApp community.', 'buzzmag' ),
	) );

		// Category Slugs Mapping
		$categories_map = array(
			'cat_slug_local'    => array( 'label' => 'Local Category Slug', 'default' => 'local' ),
			'cat_slug_offroad'  => array( 'label' => 'Off Road / Foreign Slug', 'default' => 'off-road' ),
			'cat_slug_business' => array( 'label' => 'Business Category Slug', 'default' => 'business' ),
			'cat_slug_sports'   => array( 'label' => 'Sports Category Slug', 'default' => 'sports' ),
			'cat_slug_foreign'  => array( 'label' => 'Foreign Category Slug', 'default' => 'foreign' ),
			'cat_slug_featured' => array( 'label' => 'Featured Category Slug', 'default' => 'featured' ),
			'cat_slug_politics' => array( 'label' => 'Politics Category Slug', 'default' => 'politics' ),
		);

		$p_idx = 1;
		foreach ( $categories_map as $c_key => $c_val ) {
			$wp_customize->add_setting( $c_key, array(
				'default'           => $c_val['default'],
				'sanitize_callback' => 'sanitize_text_field',
			) );

			$wp_customize->add_control( $c_key, array(
				'label'       => esc_html__( $c_val['label'], 'buzzmag' ),
				'description' => esc_html__( 'Enter category slug, category name, or category ID (e.g. local, 5). The "More" button dynamically links to its archive.', 'buzzmag' ),
				'section'     => 'rebrand_3d_settings',
				'type'        => 'text',
				'priority'    => $p_idx++,
			) );
		}

		// ==========================================
		// Portal Timezone Settings
		// ==========================================
		$wp_customize->add_setting( 'site_timezone', array(
			'default'           => 'auto',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'site_timezone', array(
			'label'       => esc_html__( 'Portal Timezone (වේලා කලාපය)', 'buzzmag' ),
			'description' => esc_html__( 'Controls timezone for Sri Lankan Calendar, Rahu Kalaya, Astrology, and News timestamps.', 'buzzmag' ),
			'section'     => 'rebrand_3d_settings',
			'type'        => 'select',
			'choices'     => array(
				'auto'         => esc_html__( 'Automatic / Sri Lanka (Asia/Colombo UTC+05:30)', 'buzzmag' ),
				'Asia/Colombo' => esc_html__( 'Asia/Colombo (Sri Lanka Time UTC+05:30)', 'buzzmag' ),
				'wp_default'   => esc_html__( 'Use WordPress Timezone (Settings > General)', 'buzzmag' ),
				'UTC'          => esc_html__( 'UTC (Coordinated Universal Time)', 'buzzmag' ),
			),
			'priority'    => 5,
		) );

		// ==========================================
		// Calendar Settings
		// ==========================================
		$wp_customize->add_setting( 'hide_calendar', array(
			'default'           => false,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'hide_calendar', array(
			'label'    => esc_html__( 'Hide Calendar Widget', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'checkbox',
			'priority' => 10,
		) );

		$wp_customize->add_setting( 'calendar_title', array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'calendar_title', array(
			'label'       => esc_html__( 'Calendar Custom Title (Leave blank for default Month/Year)', 'buzzmag' ),
			'section'     => 'rebrand_3d_settings',
			'type'        => 'text',
			'priority'    => 11,
		) );

		// ==========================================
		// Astrological Settings (Rahu Kalaya, Subha, Maru)
		// ==========================================
		$wp_customize->add_setting( 'hide_rahu_kalaya', array(
			'default'           => false,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'hide_rahu_kalaya', array(
			'label'    => esc_html__( 'Hide Rahu Kalaya (රාහු කාලය සඟවන්න)', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'checkbox',
			'priority' => 12,
		) );

		$wp_customize->add_setting( 'rahu_kalaya_label', array(
			'default'           => 'රාහු කාලය (Rahu Kalaya)',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'rahu_kalaya_label', array(
			'label'    => esc_html__( 'Rahu Kalaya Label', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 13,
		) );

		$wp_customize->add_setting( 'rahu_kalaya_override', array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'rahu_kalaya_override', array(
			'label'       => esc_html__( 'Rahu Kalaya Manual Time Override (e.g. "දහවල් 12:00 - 01:30")', 'buzzmag' ),
			'description' => esc_html__( 'Leave blank to use automatic traditional calculation.', 'buzzmag' ),
			'section'     => 'rebrand_3d_settings',
			'type'        => 'text',
			'priority'    => 14,
		) );

		$wp_customize->add_setting( 'hide_astrology_directions', array(
			'default'           => false,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'hide_astrology_directions', array(
			'label'    => esc_html__( 'Hide Subha & Maru Sitina Directions', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'checkbox',
			'priority' => 15,
		) );

		$wp_customize->add_setting( 'subha_dishawa_override', array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'subha_dishawa_override', array(
			'label'    => esc_html__( 'Subha Dishawa Override (සුබ දිශාව)', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 16,
		) );

		$wp_customize->add_setting( 'maru_dishawa_override', array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'maru_dishawa_override', array(
			'label'    => esc_html__( 'Maru Sitina Dishawa Override (මරු සිටින දිශාව)', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 17,
		) );

		// ==========================================
		// Cartoon of the Day
		// ==========================================
		$wp_customize->add_setting( 'hide_cartoon', array(
			'default'           => false,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'hide_cartoon', array(
			'label'    => esc_html__( 'Hide Cartoon of the Day', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'checkbox',
			'priority' => 20,
		) );

		$wp_customize->add_setting( 'cartoon_image', array(
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'cartoon_image', array(
		    'label'    => esc_html__( 'Cartoon of the Day Image (දවසේ කාටූනය)', 'buzzmag' ),
		    'section'  => 'rebrand_3d_settings',
		    'priority' => 21,
		) ) );

		$wp_customize->add_setting( 'cartoon_title', array(
			'default'           => 'දවසේ කාටූනය (Cartoon of the Day)',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'cartoon_title', array(
			'label'    => esc_html__( 'Cartoon Title', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 22,
		) );

		$wp_customize->add_setting( 'cartoon_desc', array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'cartoon_desc', array(
			'label'    => esc_html__( 'Cartoon Caption / Description', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 23,
		) );

		$wp_customize->add_setting( 'cartoon_link', array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'cartoon_link', array(
			'label'    => esc_html__( 'Cartoon Link (Optional external or page URL)', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 24,
		) );

		// ==========================================
		// Top Stories of the Day (දවසේ ප්‍රධාන පුවත්)
		// ==========================================
		$wp_customize->add_setting( 'hide_top_stories', array(
			'default'           => false,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'hide_top_stories', array(
			'label'    => esc_html__( 'Hide Top Stories of the Day', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'checkbox',
			'priority' => 25,
		) );

		$wp_customize->add_setting( 'top_stories_image', array(
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'top_stories_image', array(
		    'label'    => esc_html__( 'Top Stories Image (දවසේ ප්‍රධාන පුවත්)', 'buzzmag' ),
		    'section'  => 'rebrand_3d_settings',
		    'priority' => 26,
		) ) );

		$wp_customize->add_setting( 'top_stories_title', array(
			'default'           => 'දවසේ ප්‍රධාන පුවත් (Top Stories of the Day)',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'top_stories_title', array(
			'label'    => esc_html__( 'Top Stories Title', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 27,
		) );

		$wp_customize->add_setting( 'top_stories_desc', array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'top_stories_desc', array(
			'label'    => esc_html__( 'Top Stories Caption / Description', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 28,
		) );

		$wp_customize->add_setting( 'top_stories_link', array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'top_stories_link', array(
			'label'    => esc_html__( 'Top Stories Link (Optional URL)', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 29,
		) );

		// ==========================================
		// WhatsApp Community Banner
		// ==========================================
		$wp_customize->add_setting( 'hide_whatsapp_banner', array(
			'default'           => false,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'hide_whatsapp_banner', array(
			'label'    => esc_html__( 'Hide WhatsApp Community Banner', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'checkbox',
			'priority' => 30,
		) );

		$wp_customize->add_setting( 'whatsapp_link', array(
			'default'           => 'https://chat.whatsapp.com/',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'whatsapp_link', array(
			'label'    => esc_html__( 'WhatsApp Channel / Group Link', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 31,
		) );

		$wp_customize->add_setting( 'whatsapp_title', array(
			'default'           => 'Join Our WhatsApp Community',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'whatsapp_title', array(
			'label'    => esc_html__( 'WhatsApp Banner Title', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 32,
		) );

		$wp_customize->add_setting( 'whatsapp_desc', array(
			'default'           => 'Get breaking news alerts and headlines delivered directly to your phone.',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'whatsapp_desc', array(
			'label'    => esc_html__( 'WhatsApp Banner Description', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 33,
		) );

		$wp_customize->add_setting( 'whatsapp_btn_text', array(
			'default'           => 'Join Channel',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'whatsapp_btn_text', array(
			'label'    => esc_html__( 'WhatsApp Button Label', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 34,
		) );

		// ==========================================
		// Advertise With Us Banner Settings
		// ==========================================
		$wp_customize->add_setting( 'hide_advertise_banner', array(
			'default'           => false,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'hide_advertise_banner', array(
			'label'    => esc_html__( 'Hide Advertise With Us Banner', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'checkbox',
			'priority' => 35,
		) );

		$wp_customize->add_setting( 'advertise_title', array(
			'default'           => 'Advertise With Us',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'advertise_title', array(
			'label'    => esc_html__( 'Advertise Banner Title', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 36,
		) );

		$wp_customize->add_setting( 'advertise_desc', array(
			'default'           => 'Promote your brand or business to thousands of daily readers. Contact our advertising desk directly on WhatsApp.',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'advertise_desc', array(
			'label'    => esc_html__( 'Advertise Banner Description', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 37,
		) );

		$wp_customize->add_setting( 'advertise_wa_link', array(
			'default'           => 'https://chat.whatsapp.com/',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'advertise_wa_link', array(
			'label'    => esc_html__( 'Advertise WhatsApp Link (e.g. https://wa.me/...)', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 38,
		) );

		$wp_customize->add_setting( 'advertise_btn_text', array(
			'default'           => 'Chat on WhatsApp',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'advertise_btn_text', array(
			'label'    => esc_html__( 'Advertise Button Label', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 39,
		) );

		// ==========================================
		// Facebook Page Banner Settings
		// ==========================================
		$wp_customize->add_setting( 'hide_facebook_banner', array(
			'default'           => false,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'hide_facebook_banner', array(
			'label'    => esc_html__( 'Hide Facebook Page Banner', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'checkbox',
			'priority' => 40,
		) );

		$wp_customize->add_setting( 'facebook_card_title', array(
			'default'           => 'Official Facebook Page',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'facebook_card_title', array(
			'label'    => esc_html__( 'Facebook Banner Title', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 41,
		) );

		$wp_customize->add_setting( 'facebook_card_desc', array(
			'default'           => 'Follow our official Facebook page for breaking updates, live videos, and community discussions.',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'facebook_card_desc', array(
			'label'    => esc_html__( 'Facebook Banner Description', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 42,
		) );

		$wp_customize->add_setting( 'facebook_page_link', array(
			'default'           => 'https://www.facebook.com/',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'facebook_page_link', array(
			'label'    => esc_html__( 'Facebook Page URL', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 43,
		) );

		$wp_customize->add_setting( 'facebook_btn_text', array(
			'default'           => 'Follow on Facebook',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'facebook_btn_text', array(
			'label'    => esc_html__( 'Facebook Button Label', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 44,
		) );

		// ==========================================
		// TikTok Banner Settings
		// ==========================================
		$wp_customize->add_setting( 'hide_tiktok_banner', array(
			'default'           => false,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'hide_tiktok_banner', array(
			'label'    => esc_html__( 'Hide TikTok Banner', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'checkbox',
			'priority' => 45,
		) );

		$wp_customize->add_setting( 'tiktok_card_title', array(
			'default'           => 'Follow Us on TikTok',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'tiktok_card_title', array(
			'label'    => esc_html__( 'TikTok Banner Title', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 46,
		) );

		$wp_customize->add_setting( 'tiktok_card_desc', array(
			'default'           => 'Watch trending news shorts, exclusive highlights, and viral video updates.',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'tiktok_card_desc', array(
			'label'    => esc_html__( 'TikTok Banner Description', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 47,
		) );

		$wp_customize->add_setting( 'tiktok_page_link', array(
			'default'           => 'https://www.tiktok.com/',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'tiktok_page_link', array(
			'label'    => esc_html__( 'TikTok Profile URL', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 48,
		) );

		$wp_customize->add_setting( 'tiktok_btn_text', array(
			'default'           => 'Follow on TikTok',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'tiktok_btn_text', array(
			'label'    => esc_html__( 'TikTok Button Label', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 49,
		) );

		// ==========================================
		// 4 Video Channels with 5 Videos Each
		// ==========================================
		$wp_customize->add_setting( 'hide_video_channels', array(
			'default'           => false,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'hide_video_channels', array(
			'label'    => esc_html__( 'Hide Video Channels Section', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'checkbox',
			'priority' => 40,
		) );

		$wp_customize->add_setting( 'video_section_title', array(
			'default'           => 'වීඩියෝ නාලිකා (Video Channels)',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'video_section_title', array(
			'label'    => esc_html__( 'Main Video Section Title', 'buzzmag' ),
			'section'  => 'rebrand_3d_settings',
			'type'     => 'text',
			'priority' => 41,
		) );

		// Channel Defaults configuration
		$ch_defaults = array(
			1 => array( 'name' => 'Channel 1 - Biz Today (ව්‍යාපාරික පුවත්)', 'badge' => 'Biz Today', 'color' => '#e67e22' ),
			2 => array( 'name' => 'Channel 2 - Prime Bulletin (ප්‍රධාන පුවත්)', 'badge' => 'Prime News', 'color' => '#ed0e28' ),
			3 => array( 'name' => 'Channel 3 - Special Talk (විශේෂ සාකච්ඡා)', 'badge' => 'Exclusive', 'color' => '#2980b9' ),
			4 => array( 'name' => 'Channel 4 - Entertainment & Sports', 'badge' => 'Channel 4', 'color' => '#27ae60' ),
		);

		$c_priority = 50;
		for ( $ch_i = 1; $ch_i <= 4; $ch_i++ ) {
			$ch_d = $ch_defaults[ $ch_i ];

			// Channel Title
			$wp_customize->add_setting( "video_ch_{$ch_i}_title", array(
				'default'           => $ch_d['name'],
				'sanitize_callback' => 'sanitize_text_field',
			) );
			$wp_customize->add_control( "video_ch_{$ch_i}_title", array(
				'label'       => sprintf( esc_html__( 'Channel %d Title / Name', 'buzzmag' ), $ch_i ),
				'section'     => 'rebrand_3d_settings',
				'type'        => 'text',
				'priority'    => $c_priority++,
			) );

			// Channel Badge
			$wp_customize->add_setting( "video_ch_{$ch_i}_badge", array(
				'default'           => $ch_d['badge'],
				'sanitize_callback' => 'sanitize_text_field',
			) );
			$wp_customize->add_control( "video_ch_{$ch_i}_badge", array(
				'label'       => sprintf( esc_html__( 'Channel %d Badge Tag', 'buzzmag' ), $ch_i ),
				'section'     => 'rebrand_3d_settings',
				'type'        => 'text',
				'priority'    => $c_priority++,
			) );

			// Channel Color
			$wp_customize->add_setting( "video_ch_{$ch_i}_color", array(
				'default'           => $ch_d['color'],
				'sanitize_callback' => 'sanitize_hex_color',
			) );
			$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, "video_ch_{$ch_i}_color", array(
				'label'    => sprintf( esc_html__( 'Channel %d Accent Color', 'buzzmag' ), $ch_i ),
				'section'  => 'rebrand_3d_settings',
				'priority' => $c_priority++,
			) ) );

			// 5 Videos for this Channel
			for ( $v_j = 1; $v_j <= 5; $v_j++ ) {
				$wp_customize->add_setting( "video_ch_{$ch_i}_v_{$v_j}_title", array(
					'default'           => sprintf( '%s Video 0%d', $ch_d['badge'], $v_j ),
					'sanitize_callback' => 'sanitize_text_field',
				) );
				$wp_customize->add_control( "video_ch_{$ch_i}_v_{$v_j}_title", array(
					'label'       => sprintf( esc_html__( 'Ch %d - Video %d Title', 'buzzmag' ), $ch_i, $v_j ),
					'section'     => 'rebrand_3d_settings',
					'type'        => 'text',
					'priority'    => $c_priority++,
				) );

				$wp_customize->add_setting( "video_ch_{$ch_i}_v_{$v_j}_url", array(
					'default'           => '',
					'sanitize_callback' => 'esc_url_raw',
				) );
				$wp_customize->add_control( "video_ch_{$ch_i}_v_{$v_j}_url", array(
					'label'       => sprintf( esc_html__( 'Ch %d - Video %d URL (YouTube/Vimeo)', 'buzzmag' ), $ch_i, $v_j ),
					'section'     => 'rebrand_3d_settings',
					'type'        => 'text',
					'priority'    => $c_priority++,
				) );
			}
		}

		// Footer About Text
		$wp_customize->add_setting( 'footer_about_text', array(
			'default'           => 'ශ්‍රී ලංකාවේ සහ ලෝකයේ නවතම පුවත්, දේශපාලන, ව්‍යාපාරික, ක්‍රීඩා සහ විශේෂාංග පුවත් එසැනින් විශ්වාසදායී ලෙස ඔබ වෙත ගෙන එන ප්‍රමුඛතම ඩිජිටල් පුවත් සේවාව.',
			'sanitize_callback' => 'sanitize_textarea_field',
		) );
		$wp_customize->add_control( 'footer_about_text', array(
			'label'       => esc_html__( 'Footer About Description (Sinhala/English)', 'buzzmag' ),
			'section'     => 'footer_settings',
			'type'        => 'textarea',
			'priority'    => 1,
		) );

		// =========================================================================
		// AD SPACES MANAGEMENT SECTION (11 Home Ads, 11 Inner Post Ads, Sticky Bottom)
		// =========================================================================
		$wp_customize->add_section( 'buzzmag_ad_spaces_section', array(
			'title'       => esc_html__( 'Ad Spaces (Desktop & Mobile)', 'buzzmag' ),
			'description' => esc_html__( 'Configure Body Ad Scripts, Homepage Ads, Inner Post/Category Ads, Mobile Ad Slots, and Global Sticky Bottom Ad. Paste raw HTML, Google AdSense, scripts, or shortcodes. Leave empty to hide without leaving empty space.', 'buzzmag' ),
			'priority'    => 35,
		) );

		$ad_p = 1;

		// ---------------------------------------------------------------------
		// 0. TOP OF BODY AD SCRIPTS (wp_body_open)
		// ---------------------------------------------------------------------
		$wp_customize->add_setting( 'ad_header_scripts', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_header_script',
		) );
		$wp_customize->add_control( 'ad_header_scripts', array(
			'label'       => esc_html__( 'Ad Scripts (Top of <body>)', 'buzzmag' ),
			'description' => esc_html__( 'Paste Google AdSense, Google Tag Manager (GTM body), Prebid.js, or any ad scripts to inject immediately after the opening <body> tag (wp_body_open) across all pages.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		// ---------------------------------------------------------------------
		// A. GLOBAL STICKY BOTTOM AD (ALL PAGES)
		// ---------------------------------------------------------------------
		$wp_customize->add_setting( 'sticky_bottom_ad', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'sticky_bottom_ad', array(
			'label'       => esc_html__( 'Sticky Bottom Ad: Banner Code (All Pages)', 'buzzmag' ),
			'description' => esc_html__( 'Fixed at the bottom of the viewport on all pages with footer clearance compensation (e.g. 728x90, 320x50, AdSense responsive).', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'hide_sticky_bottom_close_btn', array(
			'default'           => false,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'hide_sticky_bottom_close_btn', array(
			'label'       => esc_html__( 'Sticky Bottom: Hide Close (X) Button', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'checkbox',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'hide_sticky_bottom_mobile', array(
			'default'           => false,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'hide_sticky_bottom_mobile', array(
			'label'       => esc_html__( 'Sticky Bottom: Hide on Mobile Only', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'checkbox',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'hide_sticky_bottom_ad', array(
			'default'           => false,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'hide_sticky_bottom_ad', array(
			'label'       => esc_html__( 'Sticky Bottom: Disable Completely', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'checkbox',
			'priority'    => $ad_p++,
		) );

		// ---------------------------------------------------------------------
		// A2. CUSTOMER IMAGE BANNER AD (BETWEEN STACKED ADS - VARIABLE HEIGHT)
		// ---------------------------------------------------------------------
		$wp_customize->add_setting( 'custom_customer_ad_enabled', array(
			'default'           => true,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'custom_customer_ad_enabled', array(
			'label'       => esc_html__( 'Customer Banner Ad: Enable', 'buzzmag' ),
			'description' => esc_html__( 'Displays an uploaded customer banner image between stacked Ads #1 and #2. Height adapts automatically to the image aspect ratio (e.g. 970x90 -> 718x67 on desktop).', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'checkbox',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'custom_customer_ad_image', array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'custom_customer_ad_image', array(
			'label'       => esc_html__( 'Customer Banner Ad: Image (Media Library)', 'buzzmag' ),
			'description' => esc_html__( 'Upload or select a customer banner image (e.g. 970x90, 728x90, or any horizontal aspect ratio). Scales proportionally up to 718px wide on desktop and full width on mobile without cropping.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'priority'    => $ad_p++,
		) ) );

		$wp_customize->add_setting( 'custom_customer_ad_link', array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'custom_customer_ad_link', array(
			'label'       => esc_html__( 'Customer Banner Ad: Click Link URL (Optional)', 'buzzmag' ),
			'description' => esc_html__( 'Target URL when a visitor clicks the banner (opens in a new tab). Leave blank for a non-clickable banner.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'url',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'custom_customer_ad_alt', array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'custom_customer_ad_alt', array(
			'label'       => esc_html__( 'Customer Banner Ad: Alt Text / Campaign Name (Optional)', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'text',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'custom_customer_ad_show_home_top', array(
			'default'           => true,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'custom_customer_ad_show_home_top', array(
			'label'       => esc_html__( 'Customer Banner: Show on Homepage Top (Above Lead)', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'checkbox',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'custom_customer_ad_show_home_bottom', array(
			'default'           => true,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'custom_customer_ad_show_home_bottom', array(
			'label'       => esc_html__( 'Customer Banner: Show on Homepage Bottom (Under Col 1 & 2 / Lead)', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'checkbox',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'custom_customer_ad_show_post_top', array(
			'default'           => true,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'custom_customer_ad_show_post_top', array(
			'label'       => esc_html__( 'Customer Banner: Show on Single Post & Category Top', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'checkbox',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'custom_customer_ad_show_post_bottom', array(
			'default'           => true,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'custom_customer_ad_show_post_bottom', array(
			'label'       => esc_html__( 'Customer Banner: Show on Single Post & Category Bottom', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'checkbox',
			'priority'    => $ad_p++,
		) );

		// ---------------------------------------------------------------------
		// A3. CUSTOMER SIDEBAR IMAGE AD (HOMEPAGE 3RD COLUMN & POST/CAT SIDEBAR)
		// ---------------------------------------------------------------------
		$wp_customize->add_setting( 'custom_sidebar_ad_enabled', array(
			'default'           => true,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'custom_sidebar_ad_enabled', array(
			'label'       => esc_html__( 'Customer Sidebar Ad: Enable', 'buzzmag' ),
			'description' => esc_html__( 'Displays an uploaded customer image ad in the Homepage 3rd Column and/or Single Post & Category Sidebar. Scales proportionally up to 300px wide with automatic height.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'checkbox',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'custom_sidebar_ad_image', array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'custom_sidebar_ad_image', array(
			'label'       => esc_html__( 'Customer Sidebar Ad: Image (Media Library)', 'buzzmag' ),
			'description' => esc_html__( 'Upload or select a customer sidebar ad image (e.g. 300x300, 300x250, 300x600, or any aspect ratio). Renders centered up to 300px wide with automatic height.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'priority'    => $ad_p++,
		) ) );

		$wp_customize->add_setting( 'custom_sidebar_ad_link', array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'custom_sidebar_ad_link', array(
			'label'       => esc_html__( 'Customer Sidebar Ad: Click Link URL (Optional)', 'buzzmag' ),
			'description' => esc_html__( 'Target URL when a visitor clicks the sidebar ad (opens in a new tab). Leave blank for a non-clickable image.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'url',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'custom_sidebar_ad_alt', array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'custom_sidebar_ad_alt', array(
			'label'       => esc_html__( 'Customer Sidebar Ad: Alt Text / Campaign Name (Optional)', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'text',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'custom_sidebar_ad_position', array(
			'default'           => 'top',
			'sanitize_callback' => 'buzzmag_sanitize_sidebar_ad_position',
		) );
		$wp_customize->add_control( 'custom_sidebar_ad_position', array(
			'label'       => esc_html__( 'Customer Sidebar Ad: Placement Position', 'buzzmag' ),
			'description' => esc_html__( 'Choose where in the sidebar the customer image ad appears.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'select',
			'choices'     => array(
				'top'         => esc_html__( 'Top of Sidebar', 'buzzmag' ),
				'after_first' => esc_html__( 'After 1st Card (Top Stories / Local News)', 'buzzmag' ),
				'middle'      => esc_html__( 'Middle of Sidebar', 'buzzmag' ),
				'bottom'      => esc_html__( 'Bottom of Sidebar', 'buzzmag' ),
			),
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'custom_sidebar_ad_show_home_col3', array(
			'default'           => true,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'custom_sidebar_ad_show_home_col3', array(
			'label'       => esc_html__( 'Customer Sidebar Ad: Show in Homepage 3rd Column', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'checkbox',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'custom_sidebar_ad_show_post_sidebar', array(
			'default'           => true,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'custom_sidebar_ad_show_post_sidebar', array(
			'label'       => esc_html__( 'Customer Sidebar Ad: Show in Single Post & Category Sidebar', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'checkbox',
			'priority'    => $ad_p++,
		) );

		// ---------------------------------------------------------------------
		// B. HOMEPAGE ADS (11 AD SLOTS)
		// ---------------------------------------------------------------------
		$wp_customize->add_setting( 'home_lead_top_1', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'home_lead_top_1', array(
			'label'       => esc_html__( 'Home Ad 1: Top of Leading Post (728x90 #1)', 'buzzmag' ),
			'description' => esc_html__( 'Centered above the leading post.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'home_lead_top_2', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'home_lead_top_2', array(
			'label'       => esc_html__( 'Home Ad 2: Top of Leading Post (728x90 #2)', 'buzzmag' ),
			'description' => esc_html__( 'Second ad centered above the leading post.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'home_lead_bottom_1', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'home_lead_bottom_1', array(
			'label'       => esc_html__( 'Home Ad 3: Under Columns 1 & 2 (728x90 #1)', 'buzzmag' ),
			'description' => esc_html__( 'Centered directly under the 1st and 2nd columns (News & Categories) on desktop; below lead post on mobile.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'home_lead_bottom_2', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'home_lead_bottom_2', array(
			'label'       => esc_html__( 'Home Ad 4: Under Columns 1 & 2 (728x90 #2)', 'buzzmag' ),
			'description' => esc_html__( 'Second ad stacked centered under the 1st and 2nd columns.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'home_col3_top', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'home_col3_top', array(
			'label'       => esc_html__( 'Home Ad 5: 3rd Column Beginning (300x300)', 'buzzmag' ),
			'description' => esc_html__( 'Placed at the very beginning of the 3rd Column.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'home_col3_vert_1', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'home_col3_vert_1', array(
			'label'       => esc_html__( 'Home Ad 6: 3rd Column Middle - Vertical Ad 1 (155x600)', 'buzzmag' ),
			'description' => esc_html__( 'First vertical skyscraper ad in the middle of 3rd Column (side-by-side pair).', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'home_col3_vert_2', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'home_col3_vert_2', array(
			'label'       => esc_html__( 'Home Ad 7: 3rd Column Middle - Vertical Ad 2 (155x600)', 'buzzmag' ),
			'description' => esc_html__( 'Second vertical skyscraper ad in the middle of 3rd Column (side-by-side pair).', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'home_col3_ad_1', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'home_col3_ad_1', array(
			'label'       => esc_html__( 'Home Ad 8: 3rd Column - Ad #1 (300x300)', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'home_col3_ad_2', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'home_col3_ad_2', array(
			'label'       => esc_html__( 'Home Ad 9: 3rd Column - Ad #2 (300x300)', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'show_col3_last_ads_in_col12', array(
			'default'           => true,
			'sanitize_callback' => 'buzzmag_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'show_col3_last_ads_in_col12', array(
			'label'       => esc_html__( 'Show Last Two 300x300 Ads in Columns 1 & 2', 'buzzmag' ),
			'description' => esc_html__( 'Check to show Home Ad 10 in Column 1 (after Latest News) and Home Ad 11 in Column 2 (after Local News) on Desktop. Uncheck to show them in Column 3.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'checkbox',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'home_col3_ad_3', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'home_col3_ad_3', array(
			'label'       => esc_html__( 'Home Ad 10: 300x300 Ad #3 (Column 1 or 3)', 'buzzmag' ),
			'description' => esc_html__( 'Displayed in Column 1 (after Latest News) when the checkbox above is checked; otherwise displayed in Column 3.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'home_col3_ad_4', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'home_col3_ad_4', array(
			'label'       => esc_html__( 'Home Ad 11: 300x300 Ad #4 (Column 2 or 3)', 'buzzmag' ),
			'description' => esc_html__( 'Displayed in Column 2 (after Local News) when the checkbox above is checked; otherwise displayed in Column 3.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'mobile_home_between_latest_1', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'mobile_home_between_latest_1', array(
			'label'       => esc_html__( 'Home Mobile Ad 1: Between Latest & Most Viewed (300x300 #1)', 'buzzmag' ),
			'description' => esc_html__( 'First 300x300 ad between Latest News and Top Stories / Most Viewed on mobile homepage.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'mobile_home_between_latest_2', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'mobile_home_between_latest_2', array(
			'label'       => esc_html__( 'Home Mobile Ad 2: Between Latest & Most Viewed (300x300 #2)', 'buzzmag' ),
			'description' => esc_html__( 'Second 300x300 ad between Latest News and Top Stories / Most Viewed on mobile homepage.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		// ---------------------------------------------------------------------
		// C. INNER POST & CATEGORY PAGE ADS (11 AD SLOTS)
		// ---------------------------------------------------------------------
		$wp_customize->add_setting( 'post_img_top_1', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'post_img_top_1', array(
			'label'       => esc_html__( 'Post / Category Ad 1: Top Ads (728x90 #1)', 'buzzmag' ),
			'description' => esc_html__( 'On single post: centered above post image. On category page: placed in between categories (Category archive & Latest News).', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'post_img_top_2', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'post_img_top_2', array(
			'label'       => esc_html__( 'Post / Category Ad 2: Top Ads (728x90 #2)', 'buzzmag' ),
			'description' => esc_html__( 'Second ad centered above post image / in between categories.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'post_img_bottom_1', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'post_img_bottom_1', array(
			'label'       => esc_html__( 'Post / Category Ad 3: Bottom Ads (728x90 #1)', 'buzzmag' ),
			'description' => esc_html__( 'On single post: centered below post image. On category page: placed in between categories (Latest News & Most Read).', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'post_img_bottom_2', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'post_img_bottom_2', array(
			'label'       => esc_html__( 'Post / Category Ad 4: Bottom Ads (728x90 #2)', 'buzzmag' ),
			'description' => esc_html__( 'Second ad centered below post image / in between categories.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'post_sidebar_top', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'post_sidebar_top', array(
			'label'       => esc_html__( 'Post / Category Ad 5: Side Panel Beginning (300x300)', 'buzzmag' ),
			'description' => esc_html__( 'Placed at the very top of the side panel before Category 1 (Single Post & Category Page).', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'post_sidebar_vert_1', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'post_sidebar_vert_1', array(
			'label'       => esc_html__( 'Post / Category Ad 6: Side Panel Middle - Vertical Ad 1 (155x600)', 'buzzmag' ),
			'description' => esc_html__( 'First vertical skyscraper ad in the middle of side panel, placed after Category 2 (Political) (side-by-side pair on Single Post & Category Page).', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'post_sidebar_vert_2', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'post_sidebar_vert_2', array(
			'label'       => esc_html__( 'Post / Category Ad 7: Side Panel Middle - Vertical Ad 2 (155x600)', 'buzzmag' ),
			'description' => esc_html__( 'Second vertical skyscraper ad in the middle of side panel, placed after Category 2 (Political) (side-by-side pair on Single Post & Category Page).', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'post_sidebar_ad_1', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'post_sidebar_ad_1', array(
			'label'       => esc_html__( 'Post / Category Ad 8: Side Panel - Ad #1 (300x300)', 'buzzmag' ),
			'description' => esc_html__( 'Placed after Category 1 (Local) on Single Post & Category Page.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'post_sidebar_ad_2', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'post_sidebar_ad_2', array(
			'label'       => esc_html__( 'Post / Category Ad 9: Side Panel - Ad #2 (300x300)', 'buzzmag' ),
			'description' => esc_html__( 'Placed after Category 3 (Off Road) on Single Post & Category Page.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'post_sidebar_ad_3', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'post_sidebar_ad_3', array(
			'label'       => esc_html__( 'Post / Category Ad 10: Side Panel - Ad #3 (300x300)', 'buzzmag' ),
			'description' => esc_html__( 'Placed after Category 4 (Business) on Single Post & Category Page.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'post_sidebar_ad_4', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'post_sidebar_ad_4', array(
			'label'       => esc_html__( 'Post / Category Ad 11: Side Panel - Ad #4 (300x300)', 'buzzmag' ),
			'description' => esc_html__( 'Placed after Category 5 (Sports) on Single Post & Category Page.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'mobile_post_between_latest_1', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'mobile_post_between_latest_1', array(
			'label'       => esc_html__( 'Inner Post Mobile Ad 1: Between Latest & Most Read (300x300 #1)', 'buzzmag' ),
			'description' => esc_html__( 'First 300x300 ad between Latest News and Most Read cards on mobile single post (falls back to Home Mobile Ad 1 if empty).', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		$wp_customize->add_setting( 'mobile_post_between_latest_2', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'mobile_post_between_latest_2', array(
			'label'       => esc_html__( 'Inner Post Mobile Ad 2: Between Latest & Most Read (300x300 #2)', 'buzzmag' ),
			'description' => esc_html__( 'Second 300x300 ad between Latest News and Most Read cards on mobile single post (falls back to Home Mobile Ad 2 if empty).', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		// ---------------------------------------------------------------------
		// D. SINGLE POST: END OF ARTICLE AD / SCRIPT
		// ---------------------------------------------------------------------
		$wp_customize->add_setting( 'single_article_end_ad', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'single_article_end_ad', array(
			'label'       => esc_html__( 'Single Post: End of Article Content Ad / Script', 'buzzmag' ),
			'description' => esc_html__( 'Paste ad scripts, embedAd snippet, Google AdSense, or banner code to display at the very end of the article content (directly before </article>) on single post pages.', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

		// ---------------------------------------------------------------------
		// E. FOOTER AD SLOT (OPTIONAL)
		// ---------------------------------------------------------------------
		$wp_customize->add_setting( 'footer_ad', array(
			'default'           => '',
			'sanitize_callback' => 'buzzmag_sanitize_ad_code',
		) );
		$wp_customize->add_control( 'footer_ad', array(
			'label'       => esc_html__( 'Footer Ad (Above Footer Bar)', 'buzzmag' ),
			'section'     => 'buzzmag_ad_spaces_section',
			'type'        => 'textarea',
			'priority'    => $ad_p++,
		) );

}
add_action( 'customize_register', 'buzzmag_customizer' );

// Safe Ad Code Sanitizer
function buzzmag_sanitize_ad_code( $input ) {
    if ( current_user_can( 'unfiltered_html' ) ) {
        return $input;
    }
    return wp_kses_post( $input );
}

// Sanitize Customer Sidebar Ad Position Select
function buzzmag_sanitize_sidebar_ad_position( $input ) {
    $valid = array( 'top', 'after_first', 'middle', 'bottom' );
    return in_array( $input, $valid, true ) ? $input : 'top';
}

// Safe Header Script Sanitizer
function buzzmag_sanitize_header_script( $input ) {
    if ( current_user_can( 'unfiltered_html' ) ) {
        return $input;
    }
    return $input;
}

// Textarea Escape
function buzzmag_textarea_sanitize( $input ) {
    return wp_kses_post( $input );
}

// Checkbox Sanitization
function buzzmag_sanitize_checkbox( $checked ) {
    return ( ( isset( $checked ) && true == $checked ) ? true : false );
}

// Add Changes To Head
function buzzmag_customizer_output(){ 
	$sidebar_position = get_theme_mod('sidebar_position', 'right');

	// Colors: General
	$accent_color = get_theme_mod('accent_color', '#ed0e28');
	$body_bg = get_theme_mod('body_bg', '#ffffff');
	$content_color = get_theme_mod('content_color', '#444444');
	$headings_color = get_theme_mod('headings_color', '#111111');
	$meta_color = get_theme_mod('meta_color', '#777777');
	$buttons_bg = get_theme_mod('buttons_bg', '#111111');

	// Colors: Header
	$header_bg = get_theme_mod('header_bg', '#ffffff');
	$header_color = get_theme_mod('header_color', '#111111');
	$submenu_bg = get_theme_mod('submenu_bg', '#ffffff');
	$submenu_color = get_theme_mod('submenu_color', '#111111');

	// Colors: Footer
	$footer_bg = get_theme_mod('footer_bg', '#111111');
	$footer_color = get_theme_mod('footer_color', '#777777');
	$footer_headings_color = get_theme_mod('footer_headings_color', '#ffffff');


	// Typography
	$headings_font = get_theme_mod('headings_font', 'Montserrat');
	$headings_font_weight = get_theme_mod('headings_font_weight', '700');
	$body_font = get_theme_mod('body_font', 'Roboto');
	$body_font_size = get_theme_mod('body_font_size', '16');



	//Output
	ob_start();

	if ( $sidebar_position == 'left' ) {
		echo '#fl-sidebar { float: left; }';
		echo '#fl-post-container { float: right; }';
		echo '.owl-carousel .owl-nav { left: 0; right: auto; }';
	}

	if ( get_theme_mod('fixed_header') ) {
		echo '#fl-header { position: absolute; }';
	}

	if ( get_theme_mod('sticky_tabs') ) {
		echo '.fl-loop-tabs { position: relative; }';
	}

	if ( get_theme_mod('header_drawer') ) {
		echo '#fl-drawer-icon { display: none; }';
	}


	?>

	:root {
		--fl-body-font-size: <?php echo esc_attr($body_font_size).'px'; ?>;
		--fl-body-font: <?php echo '"'.esc_attr($body_font) .'", "Helvetica Neue",Helvetica,sans-serif'; ?>;
		--fl-headings-font: <?php echo '"'.esc_attr($headings_font) .'", "Helvetica Neue",Helvetica,sans-serif;'; ?>;
		--fl-headings-font-weight: <?php echo esc_attr($headings_font_weight); ?>;

	    --fl-accent-color: <?php echo esc_attr($accent_color); ?>;

	    --fl-body-background: <?php echo esc_attr($body_bg); ?>;
	    --fl-body-color: <?php echo esc_attr($content_color); ?>;
	    --fl-headings-color: <?php echo esc_attr($headings_color); ?>;
	    --fl-meta-color: <?php echo esc_attr($meta_color); ?>;

	    --fl-button-background: <?php echo esc_attr($buttons_bg); ?>;

	    --fl-header-background: <?php echo esc_attr($header_bg); ?>;
	    --fl-header-color: <?php echo esc_attr($header_color); ?>;
	    --fl-submenu-background: <?php echo esc_attr($submenu_bg); ?>;
	    --fl-submenu-color: <?php echo esc_attr($submenu_color); ?>;

		--fl-footer-background: <?php echo esc_attr($footer_bg); ?>;
		--fl-footer-color: <?php echo esc_attr($footer_color); ?>;
		--fl-footer-headings-color: <?php echo esc_attr($footer_headings_color); ?>;

	    --fl-input-background: #ffffff;
	}

	<?php if ( !get_theme_mod('dark_mode') ) { ?>

		[data-theme="dark"] {
			--fl-headings-font-weight: 400;

		    --fl-body-background: #181818;
		    --fl-body-color: #bbbbbb;
		    --fl-headings-color: #ffffff;
		    --fl-meta-color: #888888;

		    --fl-button-background: #373737;

		    --fl-header-background: #212121;
		    --fl-header-color: #ffffff;
		    --fl-submenu-background: #212121;
		    --fl-submenu-color: #ffffff;

		    --fl-footer-background: #212121;
			--fl-footer-color: #aaaaaa;
			--fl-footer-headings-color: #ffffff;

		    --fl-input-background: #000000;
		}
	<?php }
	 
	$style = ob_get_clean();
    return $style;
}