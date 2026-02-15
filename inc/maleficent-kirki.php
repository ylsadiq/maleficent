<?php

new \Kirki\Panel(
	'maleficent_options_panel',
	[
		'priority'    => 10,
		'title'       => esc_html__( 'Maleficent Options', 'kirki' ),
		'description' => esc_html__( 'My Panel Description.', 'kirki' ),
	]
);

// Header Logo section
function maleficent_header_logo_customizer() {
	new \Kirki\Section(
	'maleficent_header_logo_section',
	[
		'title'       => esc_html__( 'Header Logo', 'kirki' ),
		'description' => esc_html__( 'Upload header logo', 'kirki' ),
		'panel'       => 'maleficent_options_panel',
		'priority'    => 160,
	]
	);

	new \Kirki\Field\Image(
		[
			'settings'    => 'header_logo',
			'label'       => esc_html__( 'Header Logo', 'kirki' ),
			'description' => esc_html__( 'Please upload header logo', 'kirki' ),
			'section'     => 'maleficent_header_logo_section',
			'default'     => get_template_directory_uri() . '/assets/img/logo/logo-white.png',
		]
	);
}
maleficent_header_logo_customizer();

// Header Info section
function maleficent_header_info_customizer() {
	new \Kirki\Section(
	'maleficent_header_info_section',
	[
		'title'       => esc_html__( 'Header Info', 'maleficent' ),
		'description' => esc_html__( 'Header contact info', 'maleficent' ),
		'panel'       => 'maleficent_options_panel',
		'priority'    => 160,
	]
	);
	new \Kirki\Field\Checkbox_Switch(
	[
		'settings'    => 'header_search_switch',
		'label'       => esc_html__( 'search switch', 'maleficent' ),
		'description' => esc_html__( 'search switch content switch', 'maleficent' ),
		'section'     => 'maleficent_header_info_section',
		'default'     => 'on',
		'choices'     => [
			'on'  => esc_html__( 'Enable', 'maleficent' ),
			'off' => esc_html__( 'Disable', 'maleficent' ),
		],
	]
	);
	new \Kirki\Field\Checkbox_Switch(
	[
		'settings'    => 'header_phone_switch',
		'label'       => esc_html__( 'Phone switch', 'maleficent' ),
		'description' => esc_html__( 'Phone switch content switch', 'maleficent' ),
		'section'     => 'maleficent_header_info_section',
		'default'     => 'on',
		'choices'     => [
			'on'  => esc_html__( 'Enable', 'maleficent' ),
			'off' => esc_html__( 'Disable', 'maleficent' ),
		],
	]
	);
		new \Kirki\Field\Text(
		[
			'settings' => 'header_phone_text',
			'label'    => esc_html__( 'Header Call Text', 'maleficent' ),
			'section'  => 'maleficent_header_info_section',
			'default'  => esc_html__( 'Free Call', 'maleficent' ),
			'priority' => 10,
		]
		);
		new \Kirki\Field\Text(
		[
			'settings' => 'header_phone_number',
			'label'    => esc_html__( 'Header Phone Number', 'maleficent' ),
			'section'  => 'maleficent_header_info_section',
			'default'  => esc_html__( '02 (256) 256 025', 'maleficent' ),
			'priority' => 10,
		]
		);
	new \Kirki\Field\Select(
		[
			'settings' => 'header_call_icon',
			'label'    => esc_html__( 'Header Call Icon', 'maleficent' ),
			'section'  => 'maleficent_header_info_section',
			'default'  => 'flaticon-phone-book',
			'choices'  => [
				'flaticon-phone-book'      => 'Phone Book - Style 1',
				'flaticon-phone-book-alt'  => 'Phone Book - Style 2',
				'flaticon-phone-book-bold' => 'Phone Book - Style 3',
			],
			'priority' => 10,
		]
	);
}
maleficent_header_info_customizer();

// Maleficent Breadcrumb Section 
function maleficent_breadcrumb_section(){
    new \Kirki\Section(
        'maleficent_breadcrumb_section',
        [
            'title'       => esc_html__( 'Breadcrumb', 'maleficent' ),
            'description' => esc_html__( 'My Breadcrumb Section Description.', 'maleficent' ),
            'panel'       => 'maleficent_options_panel',
            'priority'    => 160,
        ]
    );
	// breadcrumb title
	new \Kirki\Field\Text(
		[
			'settings' => 'breadcrumb_home_text',
			'label'    => esc_html__( 'Breadcrumb Home Text', 'maleficent' ),
			'section'  => 'maleficent_breadcrumb_section',
			'default'  => esc_html__( 'Home', 'maleficent' ),
			'priority' => 10,
		]
	);
    new \Kirki\Field\Image(
        [
            'settings'    => 'breadcrumb_bg_img',
            'label'       => esc_html__( 'Breadcrumb BG Image', 'maleficent' ),
            'description' => esc_html__( 'Please set your footer breadcrunmb image', 'maleficent' ),
            'section'     => 'maleficent_breadcrumb_section',
			'default'     => get_template_directory_uri() . '/assets/img/breadcrumb/breadcrumb-pattern.png',
        ]
    );

}
maleficent_breadcrumb_section();

// Footer section 
function maleficent_footer_customizer() {
	new \Kirki\Section(
	'maleficent_footer_section',
	[
		'title'       => esc_html__( 'Footer', 'maleficent' ),
		'description' => esc_html__( 'Footer content', 'maleficent' ),
		'panel'       => 'maleficent_options_panel',
		'priority'    => 160,
	]
	);
	// Footer Logo
	new \Kirki\Field\Image(
		[
			'settings'    => 'footer_logo',
			'label'       => esc_html__( 'Footer Logo', 'maleficent' ),
			'description' => esc_html__( 'Please upload footer logo', 'maleficent' ),
			'section'     => 'maleficent_footer_section',
			'default'     => get_template_directory_uri() . '/assets/img/logo/logo-white.png',
		]
	);
	// Footer switch
	new \Kirki\Field\Checkbox_Switch(
	[
		'settings'    => 'footer_bottom_switch',
		'label'       => esc_html__( 'Footer Bottom switch', 'maleficent' ),
		'description' => esc_html__( 'Footer Bottom content switch', 'maleficent' ),
		'section'     => 'maleficent_footer_section',
		'default'     => 'on',
		'choices'     => [
			'on'  => esc_html__( 'Enable', 'maleficent' ),
			'off' => esc_html__( 'Disable', 'maleficent' ),
		],
	]
	);
	// Footer Social Section
	new \Kirki\Section(
	'maleficent_footer_social_section',
	[
		'title'       => esc_html__( 'footer social', 'kirki' ),
		'description' => esc_html__( 'footer social media links', 'kirki' ),
		'panel'       => 'maleficent_footer_section',
		'priority'    => 160,
	]
	);

	new \Kirki\Field\Text(
	[
		'settings' => 'footer_facebook_url',
		'label'    => esc_html__( 'Facebook URL', 'kirki' ),
		'section'  => 'maleficent_footer_social_section',
		'default'  => esc_html__( '#', 'kirki' ),
		'priority' => 10,
	]
	);
	new \Kirki\Field\Text(
	[
		'settings' => 'footer_twitter_url',
		'label'    => esc_html__( 'Twitter URL', 'kirki' ),
		'section'  => 'maleficent_footer_social_section',
		'default'  => esc_html__( '#', 'kirki' ),
		'priority' => 10,
	]
	);
	new \Kirki\Field\Text(
	[
		'settings' => 'footer_linkedin_url',
		'label'    => esc_html__( 'LinkedIn URL', 'kirki' ),
		'section'  => 'maleficent_footer_social_section',
		'default'  => esc_html__( '#', 'kirki' ),
		'priority' => 10,
	]
	);
	// Footer Background Image
	new \Kirki\Field\Image(
		[
			'settings'    => 'footer_bg_image1',
			'label'       => esc_html__( 'Footer Background Image 1', 'maleficent' ),
			'description' => esc_html__( 'Please upload footer background image 1', 'maleficent' ),
			'section'     => 'maleficent_footer_section',
			'default'     => get_template_directory_uri() . '/assets/img/shape/footer/shape-01.png',
		]
		);
	new \Kirki\Field\Image(
		[
			'settings'    => 'footer_bg_image2',
			'label'       => esc_html__( 'Footer Background Image 2', 'maleficent' ),
			'description' => esc_html__( 'Please upload footer background image 2', 'maleficent' ),
			'section'     => 'maleficent_footer_section',
			'default'     => get_template_directory_uri() . '/assets/img/shape/footer/shape-02.png',
		]
		);
	new \Kirki\Field\Image(
		[
			'settings'    => 'footer_bg_image3',
			'label'       => esc_html__( 'Footer Background Image 3', 'maleficent' ),
			'description' => esc_html__( 'Please upload footer background image 3', 'maleficent' ),
			'section'     => 'maleficent_footer_section',
			'default'     => get_template_directory_uri() . '/assets/img/shape/footer/shape-03.png',
		]
		);
	new \Kirki\Field\Image(
		[
			'settings'    => 'footer_bg_image4',
			'label'       => esc_html__( 'Footer Background Image 4', 'maleficent' ),
			'description' => esc_html__( 'Please upload footer background image 4', 'maleficent' ),
			'section'     => 'maleficent_footer_section',
			'default'     => get_template_directory_uri() . '/assets/img/shape/footer/shape-04.png',
		]
		);

	// Footer copyright text
	new \Kirki\Field\Textarea(
		[
			'settings' => 'footer_copyright_text',
			'label'    => esc_html__( 'Footer Copyright Text', 'maleficent' ),
			'section'  => 'maleficent_footer_section',
			'default'  => esc_html__( '© 2024 Maleficent. All Rights Reserved.', 'maleficent' ),
			'priority' => 10,
		]
	);
}
maleficent_footer_customizer();