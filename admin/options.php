<?php
/**
 * Customizer settings and other theme related settings (fonts arrays, widget areas)
 *
 * @package Fluida
 */

/* active_callback for controls that depend on other controls' values */
function fluida_conditionals( $control ) {

	$conditionals = array(
		array(
			'id'	=> 'fluida_lpsliderimage',
			'parent'=> 'fluida_lpslider',
			'value'	=> 1,
		),
		array(
			'id'	=> 'fluida_lpslidertitle',
			'parent'=> 'fluida_lpslider',
			'value'	=> 1,
		),
		array(
			'id'	=> 'fluida_lpslidertext',
			'parent'=> 'fluida_lpslider',
			'value'	=> 1,
		),
		array(
			'id'	=> 'fluida_lpslidershortcode',
			'parent'=> 'fluida_lpslider',
			'value'	=> 2,
		),
		array(
			'id'	=> 'fluida_lpsliderserious',
			'parent'=> 'fluida_lpslider',
			'value' => 4,
		),
		array(
			'id'	=> 'fluida_lpposts',
			'parent'=> 'fluida_landingpage',
			'value'	=> 1,
		),
		array(
			'id'	=> 'fluida_lpposts_more',
			'parent'=> 'fluida_landingpage',
			'value'	=> 1,
		),
	);

	foreach ($conditionals as $elem) {
		if ( $control->id == 'fluida_settings['.$elem['id'].']' && $control->manager->get_setting('fluida_settings['.$elem['parent'].']')->value() == $elem['value'] ) return true;
	};

    return false;

} // fluida_conditionals()

$fluida_big = array(

/************* general info ***************/

'info_sections' => array(
	'cryoutspecial-about-theme' => array(
		'title' => __( 'About', 'cryout' ) . ' ' . ucwords(_CRYOUT_THEME_NAME),
		'desc' => '<img src=" ' . get_template_directory_uri() . '/admin/images/logo-about-header.png" ><br>' . __( 'Got a question? Need help?', 'cryout' ),
	),
), // info_sections

'info_settings' => array(
	'support_link_faqs' => array(
		'label' => '',
		'default' => sprintf( '<a href="#/wordpress-themes/' . _CRYOUT_THEME_NAME . '" target="_blank">%s</a>', __( 'Read the Docs', 'cryout' ) ),
		'desc' =>  '',
		'section' => 'cryoutspecial-about-theme',
	),
	'support_link_forum' => array(
		'label' => '',
		'default' => sprintf( '<a href="#/forums/f/wordpress/' . cryout_sanitize_tn( _CRYOUT_THEME_NAME ) . '" target="_blank">%s</a>', __( 'Browse the Forum', 'cryout' ) ),
		'desc' => '',
		'section' => 'cryoutspecial-about-theme',
	),
	'premium_support_link' => array(
		'label' => '',
		'default' => sprintf( '<a href="#/priority-support" target="_blank">%s</a>', __( 'Priority Support', 'cryout' ) ),
		'desc' => '',
		'section' => 'cryoutspecial-about-theme',
	),
	'rating_url' => array(
		'label' => __('Rating', 'cryout'),
		'default' => sprintf( '<a href="https://wordpress.org/support/view/theme-reviews/'. cryout_sanitize_tn( _CRYOUT_THEME_NAME ).'#postform" target="_blank">%s</a>', sprintf( __( 'Rate %s on WordPress.org', 'cryout' ) , ucwords(_CRYOUT_THEME_NAME) ) ),
		'desc' => __('If you like the theme, rate it. If you hate the theme, rate it as well. Let us know how we can make it better.', 'cryout'),
		'section' => 'cryoutspecial-about-theme',
	),
	'management' => array(
		'label' => __('Manage Theme Settings', 'cryout') ,
		'default' => sprintf( '<a href="themes.php?page=about-' . cryout_sanitize_tn( _CRYOUT_THEME_NAME ) . '-theme">%s</a>', __('Manage Theme Settings', 'cryout') ),
		'desc' => __('Theme settings can be saved, loaded or reset from the theme\'s about page.', 'cryout'),
		'section' => 'cryoutspecial-about-theme',
	),
), // info_settings

'panel_overrides' => array(
	'background' => array(
        'title' => __( 'Background', 'cryout' ),
		'desc' => __( 'Background Settings.', 'cryout' ),
		'priority' => 50,
		'section' => 'cryoutoverride-fluida_siteidentity',
		'replaces' => 'background_image',
		'type' => 'section',
	),
	'fluida_header_section' => array(
		'title' => __( 'Header Image', 'cryout' ),
		'desc' => __( 'Header Image Settings.', 'cryout' ),
		'priority' => 50,
		'section' => 'cryoutoverride-fluida_siteidentity',
		'replaces' => 'header_image',
		'type' => 'section',
	),
	'identity' => array(
		'title' => __( '站点美化/Site Identity', 'cryout' ),
		'desc' => '',
		'priority' => 50,
		'section' => 'cryoutoverride-fluida_siteidentity',
		'replaces' => 'title_tagline',
		'type' => 'section',
	),
	'colors' => array(
		'section' => 'section',
		'replaces' => 'colors',
		'type' => 'remove',
	),

), // panel_overrides

/************* panels *************/

'panels' => array(

	array('id'=>'fluida_siteidentity', 'title'=>__('站点美化/Site Identity','fluida'), 'callback'=>'', 'identifier'=>'cryoutoverride-' ),
	array('id'=>'fluida_landingpage', 'title'=>__('首页布局/Landing Page','fluida'), 'callback'=>'', 'sid'=>'' ),
	array('id'=>'fluida_general_section', 'title'=>__('常规设置/General','fluida') , 'callback'=>''),
	array('id'=>'fluida_post_section', 'title'=>__('文章设置/Post Information','fluida') , 'callback'=>''),
	array('id'=>'fluida_text_section', 'title'=>__('字体设置/Typography','fluida'), 'callback'=>''),

), // panels

/************* sections *************/

'sections' => array(

	// layout
	array('id'=>'fluida_layout', 'title'=>__('布局/Layout', 'fluida'), 'callback'=>'', 'sid'=>'', 'priority'=>51 ),
	// header
	array('id'=>'fluida_siteheader', 'title'=>__('页头/Header','fluida'), 'callback'=>'', 'sid'=> '', 'priority'=>52 ),
	// landing page
	array('id'=>'fluida_lpgeneral', 'title'=>__('设置/Settings','fluida'), 'callback'=>'', 'sid'=>'fluida_landingpage', ),
	array('id'=>'fluida_lpslider', 'title'=>__('轮播图/Slider','fluida'), 'callback'=>'', 'sid'=>'fluida_landingpage', ),
	array('id'=>'fluida_lpblocks', 'title'=>__('特色图标块/Featured Icon Blocks','fluida'), 'callback'=>'', 'sid'=>'fluida_landingpage', ),
	array('id'=>'fluida_lpboxes1', 'title'=>__('文章推荐一/Featured Boxes Top','fluida'), 'callback'=>'', 'sid'=>'fluida_landingpage', ),
	array('id'=>'fluida_lpboxes2', 'title'=>__('文章推荐二/Featured Boxes Bottom','fluida'), 'callback'=>'', 'sid'=>'fluida_landingpage', ),
	array('id'=>'fluida_lptexts', 'title'=>__('页面推荐/Text Areas','fluida'), 'callback'=>'', 'sid'=>'fluida_landingpage', ),
	// text
	array('id'=>'fluida_fontfamily', 'title'=>__('通用字体/General Font','fluida'), 'callback'=>'', 'sid'=> 'fluida_text_section'),
	array('id'=>'fluida_fontheader', 'title'=>__('标题字体/Header Fonts','fluida'), 'callback'=>'', 'sid'=> 'fluida_text_section'),
	array('id'=>'fluida_fontwidget', 'title'=>__('组件字体/Widget Fonts','fluida'), 'callback'=>'', 'sid'=> 'fluida_text_section'),
	array('id'=>'fluida_fontcontent', 'title'=>__('内容字体/Content Fonts','fluida'), 'callback'=>'', 'sid'=> 'fluida_text_section'),
	array('id'=>'fluida_textformatting', 'title'=>__('排版格式/Formatting','fluida'), 'callback'=>'', 'sid'=> 'fluida_text_section'),
	// general
	array('id'=>'fluida_contentstructure', 'title'=>__('样式调整/Structure','fluida'), 'callback'=>'', 'sid'=> 'fluida_general_section'),
	array('id'=>'fluida_colors', 'title'=>__('站点颜色/Colors','fluida'), 'callback'=>'', 'sid'=> '', 'priority'=>61 ),
	array('id'=>'fluida_contentgraphics', 'title'=>__('页面特效动画/Decorations','fluida'), 'callback'=>'', 'sid'=> 'fluida_general_section'),
	array('id'=>'fluida_postimage', 'title'=>__('特色图片样式/Post Images','fluida'), 'callback'=>'', 'sid'=> 'fluida_general_section'),
	array('id'=>'fluida_searchbox', 'title'=>__('搜索框位置/Search Box Locations','fluida'), 'callback'=>'', 'sid'=> 'fluida_general_section'),
	array('id'=>'fluida_socials', 'title'=>__('社交图标/Social Icons','fluida'), 'callback'=>'', 'sid'=>'fluida_general_section'),
	// post info
	array('id'=>'fluida_featured', 'title'=>__('特色图片/Featured Image', 'fluida'), 'callback'=>'', 'sid'=>'fluida_post_section'),
	array('id'=>'fluida_metas', 'title'=>__('文章信息/Meta Information','fluida'), 'callback'=>'', 'sid'=> 'fluida_post_section'),
	array('id'=>'fluida_excerpts', 'title'=>__('摘要节选/Excerpts','fluida'), 'callback'=>'', 'sid'=> 'fluida_post_section'),
	array('id'=>'fluida_comments', 'title'=>__('评论/Comments','fluida'), 'callback'=>'', 'sid'=> 'fluida_post_section'),
	// post excerpt
	array('id'=>'fluida_excerpthome', 'title'=>__('Home Page','fluida'), 'callback'=>'', 'sid'=> 'excerpt_section'),
	array('id'=>'fluida_excerptsticky', 'title'=>__('Sticky Posts','fluida'), 'callback'=>'', 'sid'=> 'excerpt_section'),
	array('id'=>'fluida_excerptarchive', 'title'=>__('Archive and Category Pages','fluida'), 'callback'=>'', 'sid'=> 'excerpt_section'),
	array('id'=>'fluida_excerptlength', 'title'=>__('Post Excerpt Length ','fluida'), 'callback'=>'', 'sid'=> 'excerpt_section'),
	array('id'=>'fluida_excerptdots', 'title'=>__('Excerpt suffix','fluida'), 'callback'=>'', 'sid'=> 'excerpt_section'),
	array('id'=>'fluida_excerptcont', 'title'=>__('Continue reading link text ','fluida'), 'callback'=>'', 'sid'=> 'excerpt_section'),
	// misc
	array('id'=>'fluida_misc', 'title'=>__('样式设置/Miscellaneous','fluida'), 'callback'=>'', 'sid'=>'', 'priority'=>72 ),

	/*** developer options ***/
	//array('id'=>'fluida_developer', 'title'=>__('[ Developer Options ]','fluida'), 'callback'=>'', 'sid'=>'', 'priority'=>101 ),

), // sections

/************ clone options *********/
'clones' => array (
	'fluida_lpboxes' => 2,
),

/************* settings *************/

'options' => array (
	//////////////////////////////////////////////////// Layout ////////////////////////////////////////////////////
	array(
	'id' => 'fluida_sitelayout',
		'type' => 'radioimage',
		'label' => __('主要布局','fluida'),
		'choices' => array(
			'1c' => array(
				'label' => __("One column (no sidebars)","fluida"),
				'url'   => '%s/admin/images/1c.png'
			),
			'2cSr' => array(
				'label' => __("Two columns, sidebar on the right","fluida"),
				'url'   => '%s/admin/images/2cSr.png'
			),
			'2cSl' => array(
				'label' => __("Two columns, sidebar on the left","fluida"),
				'url'   => '%s/admin/images/2cSl.png'
			),
			'3cSr' => array(
				'label' => __("Three columns, sidebars on the right","fluida"),
				'url'   => '%s/admin/images/3cSr.png'
			),
			'3cSl' => array(
				'label' => __("Three columns, sidebars on the left","fluida"),
				'url'   => '%s/admin/images/3cSl.png'
			),
			'3cSs' => array(
				'label' => __("Three columns, one sidebar on each side","fluida"),
				'url'   => '%s/admin/images/3cSs.png'
			),
		),
		'desc' => __("定义一般站点布局。<br>这可以被单个页面覆盖。","fluida"),
	'section' => 'fluida_layout' ),
	array(
	'id' => 'fluida_sitewidth',
		'type' => 'slider',
		'label' => '网站宽度',
		'min' => 960, 'max' => 1920, 'step' => 10, 'um' => 'px',
		'desc' => __("选择您网站的最大宽度（以像素为单位）。","fluida"),
	'section' => 'fluida_layout' ),

	/* array(
	'id' => 'fluida_contentwidth',
		'type' => 'slidertwo',
		'label' => 'Content/Sidebar Widths',
		'min' => 20, 'max' => 80, 'step' => 1, 'total' => 100, 'um' => '%',
		'desc' => __("Select the width (in percentage) of your <b>content</b> and <b>sidebar(s)</b>. When using a 3 columns layout (with 2 sidebars) they will each have half the configured width.","fluida"),
	'section' => 'fluida_layout' ), */

	array(
	'id' => 'fluida_layoutalign',
		'type' => 'select',
		'label' => __('主题对齐','fluida'),
		'values' => array( 0, 1, 2, 3 ),
		'labels' => array( __('Left contained','fluida'), __('Left','fluida'), __('Center (default)','fluida'), __('Center contained','fluida') ),
		'desc' => __("控制整个主题内容在浏览器中的对齐方式","fluida"),
	'section' => 'fluida_layout' ),

	array(
	'id' => 'fluida_primarysidebar',
		'type' => 'slider',
		'label' => '左侧边栏宽度',
		'min' => 200, 'max' => 600, 'step' => 10, 'um' => 'px',
		'desc' => __("左侧边栏的宽度（以像素为单位）。","fluida"),
	'section' => 'fluida_layout' ),
	array(
	'id' => 'fluida_secondarysidebar',
		'type' => 'slider',
		'label' => '右侧边栏宽度',
		'min' => 200, 'max' => 600, 'step' => 10, 'um' => 'px',
		'desc' => __("右侧边栏的宽度（以像素为单位）。","fluida"),
	'section' => 'fluida_layout' ),

	array(
	'id' => 'fluida_magazinelayout',
		'type' => 'radioimage',
		'label' => __('杂志排版','fluida'),
		'choices' => array(
			'1' => array(
				'label' => __("单列","fluida"),
				'url'   => '%s/admin/images/magazine-1col.png'
			),
			'2' => array(
				'label' => __("双列","fluida"),
				'url'   => '%s/admin/images/magazine-2col.png'
			),
			'3' => array(
				'label' => __("三列","fluida"),
				'url'   => '%s/admin/images/magazine-3col.png'
			),
		),
		'desc' => __("此布局适用于帖子列表，并将按列排列帖子。","fluida"),
	'section' => 'fluida_layout' ),
	array(
	'id' => 'fluida_contentmargintop',
		'type' => 'number',
		'label' => __('上边距','fluida'),
		'desc' => __("设置内容和菜单/标题图像之间的边距（以像素为单位）。如果想让内容区域和菜单加入，可以设置为0。（也可以接受负值以获得良好的效果。）","fluida"),
	'section' => 'fluida_layout' ),
	array(
	'id' => 'fluida_contentpadding',
		'type' => 'number',
		'label' => __('站点左/右填充','fluida'),
		'desc' => __("设置站点中间区域的左/右填充（以像素为单位）。","fluida"),
	'section' => 'fluida_layout' ),
	array(
	'id' => 'fluida_elementpadding',
		'type' => 'select',
		'label' => __('帖子/页面左/右填充','fluida'),
		'values' => cryout_gen_values( 0, 10, 1, array('um'=>'') ),
		'desc' => __("为每个页面/帖子/内容元素设置左/右填充（百分比）","fluida"),
	'section' => 'fluida_layout' ),

	array(
	'id' => 'fluida_footercols',
		'type' => 'select',
		'label' => __("页脚小部件","fluida"),
		'values' => array(0, 1, 2, 3, 4),
		'labels' => array( "All in a row" , "1 Column", "2 Columns" , "3 Columns" , "4 Columns" ),
		'desc' => __("设置每行要显示的页脚小部件的数量。","fluida"),
	'section' => 'fluida_layout' ),
	array(
	'id' => 'fluida_footeralign',
		'type' => 'select',
		'values' => array( 0 , 1 ),
		'labels' => array( __("Default","fluida"), __("Center","fluida") ),
		'label' => __('页脚小部件对齐方式','fluida'),
		'desc' => __("激活以居中对齐页脚小部件。","fluida"),
	'section' => 'fluida_layout' ),

	// Header
	array(
	'id' => 'fluida_menuheight',
		'type' => 'number',
		'min' => 45,
		'max' => 200,
		'label' => __('页眉/菜单高度','fluida'),
		'desc' => __("选择菜单/标题高度（以像素为单位）。","fluida"),
	'section' => 'fluida_siteheader' ),
	array(
	'id' => 'fluida_menustyle',
		'type' => 'select',
		'values' => array( 0 , 1 ),
		'labels' => array( __("Normal","fluida"), __("Fixed","fluida") ),
		'label' => __('菜单样式','fluida'),
		'desc' => __("选择菜单外观样式。","fluida"),
	'section' => 'fluida_siteheader' ),
	array(
	'id' => 'fluida_menulayout',
		'type' => 'select',
		'values' => array( 0 , 1, 2 ),
		'labels' => array( __("Left", "fluida"), __("Right","fluida"), __("Center","fluida") ),
		'label' => __('菜单布局','fluida'),
		'desc' => __("选择主菜单的布局","fluida"),
	'section' => 'fluida_siteheader' ),
	array(
	'id' => 'fluida_headerheight',
		'type' => 'number',
		'min' => 0,
		'max' => 800,
		'label' => __('标题图像高度','fluida'),
		'desc' => __("选择标题图像高度（以像素为单位）。更改此设置后，您将需要重新设置标题图片（如果您之前使用过裁剪过的图片）并重新创建您的特色图片（如果您启用了特色图片作为标题图片选项（在特色图片下））","fluida"),
	'section' => 'fluida_siteheader' ),
	array(
	'id' => 'fluida_headerresponsive',
		'type' => 'select',
		'values' => array( 0 , 1 ),
		'labels' => array( __("Cropped","fluida"), __("Responsive","fluida") ),
		'label' => __('标题图片响应','fluida'),
		'desc' => __("选择标题图片的外观和行为方式。响应式标题图像将根据查看的分辨率进行缩放，而裁剪标题图像将始终具有配置的高度。","fluida"),
	'section' => 'fluida_siteheader' ),
	array(
	'id' => 'fluida_siteheader',
		'type' => 'select',
		'label' => __('站点标题内容','fluida'),
		'values' => array( 'title' , 'logo' , 'both' , 'empty' ),
		'labels' => array( __("Site Title","fluida"), __("Logo","fluida"), __("Logo & Site Title","fluida"), __("Empty","fluida") ),
		'desc' => '',
	'section' => 'fluida_siteheader' ),
	array(
	'id' => 'fluida_sitetagline',
		'type' => 'checkbox',
		'label' => __('显示LOGO','fluida'),
		'desc' => '',
	'section' => 'fluida_siteheader' ),
	array(
	'id' => 'fluida_logoupload',
		'type' => 'media-image',
		'label' => __('LOGO图片','fluida'),
		'desc' => __("LOGO图片将显示在页面左上角","fluida"),
		'disable_if' => 'the_custom_logo',
	'section' => 'fluida_siteheader' ),
	array(
	'id' => 'fluida_headerwidgetwidth',
		'type' => 'select',
		'label' => __("页眉小部件宽度","fluida"),
		'values' => array( "100%" , "60%" , "50%" , "33%" , "25%" ),
		'desc' => '',
	'section' => 'fluida_siteheader' ),
	array(
	'id' => 'fluida_headerwidgetalign',
		'type' => 'select',
		'label' => __("标题小部件对齐","fluida"),
		'values' => array( 'left' , 'center' , 'right' ),
		'labels' => array( __("Left","fluida"), __("Center","fluida"), __("Right","fluida") ),
		'desc' => __("设置后，标题小部件区域将显示在标题图像的顶部。","fluida"),
	'section' => 'fluida_siteheader' ),

	//////////////////////////////////////////////////// Landing Page ////////////////////////////////////////////////////
	array(
	'id' => 'fluida_landingpage',
		'type' => 'select',
		'label' => __('首页布局','fluida'),
		'values' => array( 1, 0 ),
		'labels' => array( __("Enabled","fluida"), __("Disabled (use WordPress homepage)","fluida") ),
		'desc' => __("允许使用主题的首页布局代替默认布局","fluida"),
	'section' => 'fluida_lpgeneral' ),
	array(
	'id' => 'fluida_lpposts',
		'type' => 'select',
		'label' => __( '文章', 'fluida' ),
		'values' => array( 1, 0 ),
		'labels' => array( __("Enabled","fluida"), __("Disabled","fluida") ),
		'desc' => __("是否在首页显示文章推荐","fluida"),
		'active_callback' => 'fluida_conditionals',
	'section' => 'fluida_lpgeneral' ),
	array(
	'id' => 'fluida_lpposts_more',
		'type' => 'text',
		'label' => __( '更多文章按钮自定义', 'fluida' ),
		'desc' => __("定义“阅读更多”按钮上使用的文本。","fluida"),
		'active_callback' => 'fluida_conditionals',
	'section' => 'fluida_lpgeneral' ),

	// slider
	array(
	'id' => 'fluida_lpslider',
		'type' => 'select',
		'label' => __('轮播图','fluida'),
		'values' => array( 4, 2, 1, 3, 0 ),
		'labels' => array( __("Serious Slider", "fluida"), __("Use Shortcode","fluida"), __("Static Image","fluida"), __("Header Image","fluida"), __("Disabled","fluida") ),
		'desc' => sprintf( __("首页轮播图功能。 要创建高级轮播图, 使用我们的 <a href='%s' target='_blank'>Serious Slider</a> 插件或者其他轮播图插件。","fluida"), 'https://wordpress.org/plugins/cryout-serious-slider/' ),
	'section' => 'fluida_lpslider' ),
	array(
	'id' => 'fluida_lpsliderimage',
		'type' => 'media-image',
		'label' => __('轮播图','fluida'),
		'desc' => __('可以通过设置新的静态图像来替换默认图像。', 'fluida'),
		'active_callback' => 'fluida_conditionals',
	'section' => 'fluida_lpslider' ),
	array(
	'id' => 'fluida_lpslidertitle',
		'type' => 'text',
		'label' => __('轮播图标题','fluida'),
		'desc' => '',
		'input_attrs' => array( 'placeholder' => __('Title', 'fluida') ),
		'active_callback' => 'fluida_conditionals',
	'section' => 'fluida_lpslider' ),
	array(
	'id' => 'fluida_lpslidertext',
		'type' => 'textarea',
		'label' => '',
		'desc' => '',
		'input_attrs' => array( 'placeholder' => __('Text', 'fluida') ),
		'active_callback' => 'fluida_conditionals',
	'section' => 'fluida_lpslider' ),
	array(
	'id' => 'fluida_lpsliderlink',
		'type' => 'url',
		'label' => __('Slider Link','fluida'),
		'desc' => '',
		'active_callback' => 'fluida_conditionals',
	'section' => 'fluida_lpslider' ),
	array(
	'id' => 'fluida_lpslidershortcode',
		'type' => 'text',
		'label' => __('Shortcode','fluida'),
		'desc' => __('Enter shortcode provided by slider plugin. The plugin will be responsible for the slider\'s appearance.','fluida'),
		'active_callback' => 'fluida_conditionals',
	'section' => 'fluida_lpslider' ),
	array(
	'id' => 'fluida_lpsliderserious',
		'type' => 'select',
		'label' => __('Serious Slider','fluida'),
		'values' => cryout_serious_slides_for_customizer(1, 0),
		'labels' => cryout_serious_slides_for_customizer(2, __(' - Please install, activate or update Serious Slider plugin - ', 'fluida'), __(' - No sliders defined - ', 'fluida') ),
		'desc' => __('Select the desired slider from the list. Sliders can be administered in the dashboard.','fluida'),
		'active_callback' => 'fluida_conditionals',
	'section' => 'fluida_lpslider' ),

	// blocks
	array(
	'id' => 'fluida_lpblockmaintitle',
		'type' => 'text',
		'label' => __('特色图标块标题','fluida'),
		'desc' => '',
	'section' => 'fluida_lpblocks' ),
	array(
	'id' => 'fluida_lpblockmaindesc',
		'type' => 'textarea',
		'label' => __( '特色图标块描述', 'fluida' ),
		'desc' => __("为此部分配置标题和描述。","fluida"),
	'section' => 'fluida_lpblocks' ),
	array(
	'id' => 'fluida_lpblockoneicon',
		'type' => 'iconselect',
		'label' => __('图标一','fluida'),
		'values' => array(),
		'labels' => array(),
		'desc' => '',
	'section' => 'fluida_lpblocks' ),
	array(
	'id' => 'fluida_lpblockone',
		'type' => 'select',
		'label' => '',
		'values' => cryout_pages_for_customizer(1, __('- Disabled - ', 'fluida') ),
		'labels' => cryout_pages_for_customizer(2, __('- Disabled - ', 'fluida') ),
		'desc' => __("定义内容和图标。","fluida"),
	'section' => 'fluida_lpblocks' ),

	array(
	'id' => 'fluida_lpblocktwoicon',
		'type' => 'iconselect',
		'label' => __('图标二','fluida'),
		'values' => array(),
		'labels' => array(),
		'desc' => '',
	'section' => 'fluida_lpblocks' ),
	array(
	'id' => 'fluida_lpblocktwo',
		'type' => 'select',
		'label' => '',
		'values' => cryout_pages_for_customizer(1, __('- Disabled - ', 'fluida') ),
		'labels' => cryout_pages_for_customizer(2, __('- Disabled - ', 'fluida') ),
		'desc' => __("定义内容和图标。","fluida"),
	'section' => 'fluida_lpblocks' ),

	array(
	'id' => 'fluida_lpblockthreeicon',
		'type' => 'iconselect',
		'label' => __('图标三','fluida'),
		'values' => array(),
		'labels' => array(),
		'desc' => '',
	'section' => 'fluida_lpblocks' ),
	array(
	'id' => 'fluida_lpblockthree',
		'type' => 'select',
		'label' => '',
		'values' => cryout_pages_for_customizer(1, __('- Disabled - ', 'fluida') ),
		'labels' => cryout_pages_for_customizer(2, __('- Disabled - ', 'fluida') ),
		'desc' => __("定义内容和图标。","fluida"),
	'section' => 'fluida_lpblocks' ),

	array(
	'id' => 'fluida_lpblockfouricon',
		'type' => 'iconselect',
		'label' => __('图标四','fluida'),
		'values' => array(),
		'labels' => array(),
		'desc' => '',
	'section' => 'fluida_lpblocks' ),
	array(
	'id' => 'fluida_lpblockfour',
		'type' => 'select',
		'label' => '',
		'values' => cryout_pages_for_customizer(1, __('- Disabled - ', 'fluida') ),
		'labels' => cryout_pages_for_customizer(2, __('- Disabled - ', 'fluida') ),
		'desc' => __("定义内容和图标。","fluida"),
	'section' => 'fluida_lpblocks' ),
	array(
	'id' => 'fluida_lpblockscontent',
		'type' => 'select',
		'label' => __('图标块内容','fluida'),
		'values' => array( 0, 1 ),
		'labels' => array( __("Excerpt","fluida"), __("Full Content","fluida") ),
		'desc' => __("配置文本的长度和外观。","fluida"),
	'section' => 'fluida_lpblocks' ),
	array(
	'id' => 'fluida_lpblocksclick',
		'type' => 'checkbox',
		'label' => __('使图标可点击（链接到它们各自的页面）。','fluida'),
		'desc' => '',
	'section' => 'fluida_lpblocks' ),


	// boxes #cloned#
	array(
	'id' => 'fluida_lpboxmaintitle#',
		'type' => 'text',
		'label' => __('章节推荐标题','fluida'),
		'desc' => __("配置此部分的标题。","fluida"),
	'section' => 'fluida_lpboxes#' ),
	array(
	'id' => 'fluida_lpboxmaindesc#',
		'type' => 'textarea',
		'label' => __( '章节推荐描述', 'fluida' ),
		'desc' => __("配置此部分的描述。","fluida"),
	'section' => 'fluida_lpboxes#' ),
	array(
	'id' => 'fluida_lpboxcat#',
		'type' => 'select',
		'label' => __('推荐分类','fluida'),
		'values' => cryout_categories_for_customizer(1, __('All Categories', 'fluida'), __('- Disabled - ', 'fluida') ),
		'labels' => cryout_categories_for_customizer(2, __('All Categories', 'fluida'), __('- Disabled - ', 'fluida') ),
		'desc' => __("选择要推荐的分类","fluida"),
	'section' => 'fluida_lpboxes#' ),
	array(
	'id' => 'fluida_lpboxcount#',
		'type' => 'number',
		'input_attrs' => array(
			'min' => 1,
			'max' => 100,
		),
		'label' => __('推荐数量','fluida'),
		'desc' => __("配置要在首页上显示的文章数量。","fluida"),
	'section' => 'fluida_lpboxes#' ),
	array(
	'id' => 'fluida_lpboxrow#',
		'type' => 'select',
		'label' => __('每行显示数量','fluida'),
		'values' => array( 1, 2, 3, 4 ),
		'desc' => __("每行显示文章的数量","fluida"),
	'section' => 'fluida_lpboxes#' ),
	array(
	'id' => 'fluida_lpboxheight#',
		'type' => 'number',
		'input_attrs' => array(
			'min' => 1,
			'max' => 2000,
		),
		'label' => __('行高','fluida'),
		'desc' => __("配置框图像高度（以像素为单位）。宽度是一个百分比，取决于站点总宽度和每行的列数。","fluida"),
	'section' => 'fluida_lpboxes#' ),
	array(
	'id' => 'fluida_lpboxlayout#',
		'type' => 'select',
		'label' => __('文章布局','fluida'),
		'values' => array( 1, 2 ),
		'labels' => array( __("Full width","fluida"), __("Boxed (content width)","fluida") ),
		'desc' => __("选择需要的文章布局","fluida"),
	'section' => 'fluida_lpboxes#' ),
	array(
	'id' => 'fluida_lpboxmargins#',
		'type' => 'select',
		'label' => __('文章间隔','fluida'),
		'values' => array( 1, 2 ),
		'labels' => array( __("紧凑","fluida"), __("分散","fluida") ),
		'desc' => __("选择分散或者紧凑布局","fluida"),
	'section' => 'fluida_lpboxes#' ),
	array(
	'id' => 'fluida_lpboxanimation#',
		'type' => 'select',
		'label' => __('悬停动画','fluida'),
		'values' => array( 1, 2 ),
		'labels' => array( __("动态","fluida"), __("静态","fluida") ),
		'desc' => __("悬停动画的显示方式。“动态”使内容出现在特色图像内，而“静态”则在图像下方显示内容。","fluida"),
	'section' => 'fluida_lpboxes#' ),
	array(
	'id' => 'fluida_lpboxreadmore#',
		'type' => 'text',
		'label' => __('阅读更多按钮','fluida'),
		'desc' => __("自定义“阅读更多”按钮文本。","fluida"),
	'section' => 'fluida_lpboxes#' ),
	array(
	'id' => 'fluida_lpboxlength#',
		'type' => 'number',
		'input_attrs' => array(
			'min' => 1,
			'max' => 100,
		),
		'label' => __('文章内容长度','fluida'),
		'desc' => __("限制文本长度（以字为单位）。","fluida"),
	'section' => 'fluida_lpboxes#' ),

	// texts
	array(
	'id' => 'fluida_lptextone',
		'type' => 'select',
		'label' => __('页面推荐1','fluida'),
		'values' => cryout_pages_for_customizer(1, __('Disabled', 'fluida') ),
		'labels' => cryout_pages_for_customizer(2, __('Disabled', 'fluida') ),
		'desc' => __("This text area is displayed between the slider and the columns","fluida"),
	'section' => 'fluida_lptexts' ),
	array(
	'id' => 'fluida_lptexttwo',
		'type' => 'select',
		'label' => __('页面推荐2','fluida'),
		'values' => cryout_pages_for_customizer(1, __('Disabled', 'fluida') ),
		'labels' => cryout_pages_for_customizer(2, __('Disabled', 'fluida') ),
		'desc' => __("This text area is displayed between the columns and the posts","fluida"),
	'section' => 'fluida_lptexts' ),
	array(
	'id' => 'fluida_lptextthree',
		'type' => 'select',
		'label' => __('页面推荐3','fluida'),
		'values' => cryout_pages_for_customizer(1, __('Disabled', 'fluida') ),
		'labels' => cryout_pages_for_customizer(2, __('Disabled', 'fluida') ),
		'desc' => __("This text area is displayed between the columns and the posts","fluida"),
	'section' => 'fluida_lptexts' ),
	array(
	'id' => 'fluida_lptextfour',
		'type' => 'select',
		'label' => __('页面推荐4','fluida'),
		'values' => cryout_pages_for_customizer(1, __('Disabled', 'fluida') ),
		'labels' => cryout_pages_for_customizer(2, __('Disabled', 'fluida') ),
		'desc' => __("This text area is displayed below the posts list.<br><br>Page properties that will be used:<br>- page title as text title<br>- page content as text content<br>- page featured image as text area background image","fluida"),
	'section' => 'fluida_lptexts' ),


	//////////////////////////////////////////////////// Colors ////////////////////////////////////////////////////

	array(
	'id' => 'fluida_sitebackground',
		'type' => 'color',
		'label' => __('网站背景','fluida'),
		'desc' => '',
	'section' => 'fluida_colors' ),
	array(
	'id' => 'fluida_sitetext',
		'type' => 'color',
		'label' => __('文字颜色','fluida'),
		'desc' => '',
	'section' => 'fluida_colors' ),
	array(
	'id' => 'fluida_contentbackground',
		'type' => 'color',
		'label' => __('文章背景','fluida'),
		'desc' => __('主页文章和主页侧边栏','fluida'),
	'section' => 'fluida_colors' ),
	array(
	'id' => 'fluida_contentbackground2',
		'type' => 'color',
		'label' => __('二级文章北京','fluida'),
		'desc' => __('二级侧边栏','fluida'),
	'section' => 'fluida_colors' ),
	array(
	'id' => 'fluida_menubackground',
		'type' => 'color',
		'label' => __('页头背景','fluida'),
		'desc' => '',
	'section' => 'fluida_colors' ),
	array(
	'id' => 'fluida_menutext',
		'type' => 'color',
		'label' => __('菜单文字','fluida'),
		'desc' => '',
	'section' => 'fluida_colors' ),
	array(
	'id' => 'fluida_submenutext',
		'type' => 'color',
		'label' => __('子菜单文本','fluida'),
		'desc' => '',
	'section' => 'fluida_colors' ),
	array(
	'id' => 'fluida_footerbackground',
		'type' => 'color',
		'label' => __('页脚背景','fluida'),
		'desc' => '',
	'section' => 'fluida_colors' ),
	array(
	'id' => 'fluida_footertext',
		'type' => 'color',
		'label' => __('页脚文本','fluida'),
		'desc' => '',
	'section' => 'fluida_colors' ),
	array(
	'id' => 'fluida_accent1',
		'type' => 'color',
		'label' => __('主色调','fluida'),
		'desc' => '',
	'section' => 'fluida_colors' ),
	array(
	'id' => 'fluida_accent2',
		'type' => 'color',
		'label' => __('次色调','fluida'),
		'desc' => '',
	'section' => 'fluida_colors' ),

	//////////////////////////////////////////////////// Fonts ////////////////////////////////////////////////////
	array( // general font
	'id' => 'fluida_fgeneralsize',
		'type' => 'select',
		'label' => __('通用字体','fluida'),
		'values' => cryout_gen_values( 12, 20, 1, array('um'=>'px') ),
		'desc' => '',
	'section' => 'fluida_fontfamily' ),
	array(
	'id' => 'fluida_fgeneralweight',
		'type' => 'select',
		'label' => '',
		'values' => array('300','400','700','800'),
		'labels' => array( __('300 (ligher)','fluida'), __('400 (normal)','fluida'), __('700 (bold)','fluida'), __('800 (bolder)','fluida') ),
		'desc' => '',
	'section' => 'fluida_fontfamily' ),
	array(
	'id' => 'fluida_fgeneral',
		'type' => 'font',
		'label' => '',
		'desc' => __("选择站点的常规字体选项。适用于未进行过其他字体设置的所有内容。","fluida"),
	'section' => 'fluida_fontfamily' ),
	array(
	'id' => 'fluida_fgeneralgoogle',
		'type' => 'googlefont',
		'label' => '',
		'desc' => __("在上面的字段中插入 Google 字体名称/标识符以覆盖所选的内置字体。<br><br>当使用谷歌字体作为通用字体时，确保它们也有多个字体粗细并且你指定它们 例如 : <em>Roboto：400,300,500,700</em><br><br> <strong>附加信息:</strong><br>推荐使用 <em>首选主题字体</em> 类别下的字体，因为它们使用了所有字体粗细贯穿整个主题。","fluida"),
		'input_attrs' => array( 'placeholder' => __('or enter Google Font','fluida') ),
	'section' => 'fluida_fontfamily' ),

	array( // site title font
	'id' => 'fluida_fsitetitlesize',
		'type' => 'select',
		'label' => __('Site Title','fluida'),
		'values' => cryout_gen_values( 90, 250, 10, array('um'=>'%') ),
		'desc' => '',
	'section' => 'fluida_fontheader' ),
	array(
	'id' => 'fluida_fsitetitleweight',
		'type' => 'select',
		'label' => '',
		'values' => array('300','400','700','800'),
		'labels' => array( __('300 (ligher)','fluida'), __('400 (normal)','fluida'), __('700 (bold)','fluida'), __('800 (bolder)','fluida') ),
		'desc' => '',
	'section' => 'fluida_fontheader' ),
	array(
	'id' => 'fluida_fsitetitle',
		'type' => 'font',
		'label' => '',
		'desc' => '',
	'section' => 'fluida_fontheader' ),
	array(
	'id' => 'fluida_fsitetitlegoogle',
		'type' => 'text',
		'label' => '',
		'desc' => __("在上面的字段中插入 Google 字体名称/标识符以覆盖所选字体。","fluida"),
		'input_attrs' => array( 'placeholder' => __('or enter Google Font','fluida') ),
	'section' => 'fluida_fontheader' ),

	array( // menu font
	'id' => 'fluida_fmenusize',
		'type' => 'select',
		'label' => __('Main Menu','fluida'),
		'values' => cryout_gen_values( 80, 140, 5, array('um'=>'%') ),
		'desc' => '',
	'section' => 'fluida_fontheader' ),
	array(
	'id' => 'fluida_fmenuweight',
		'type' => 'select',
		'label' => '',
		'values' => array('300','400','700','800'),
		'labels' => array( __('300 (ligher)','fluida'), __('400 (normal)','fluida'), __('700 (bold)','fluida'), __('800 (bolder)','fluida') ),
		'desc' => '',
	'section' => 'fluida_fontheader' ),
	array(
	'id' => 'fluida_fmenu',
		'type' => 'font',
		'label' => '',
		'desc' => __("在上面的字段中插入 Google 字体名称/标识符以覆盖所选字体。","fluida"),
	'section' => 'fluida_fontheader' ),
	array(
	'id' => 'fluida_fmenugoogle',
		'type' => 'googlefont',
		'label' => '',
		'desc' => '',
		'input_attrs' => array( 'placeholder' => __('or enter Google Font','fluida') ),
	'section' => 'fluida_fontheader' ),

	array( // widget fonts
	'id' => 'fluida_fwtitlesize',
		'type' => 'select',
		'label' => __('Widget Title','fluida'),
		'values' => cryout_gen_values( 80, 120, 10, array('um'=>'%') ),
		'desc' => '',
	'section' => 'fluida_fontwidget' ),
	array(
	'id' => 'fluida_fwtitleweight',
		'type' => 'select',
		'label' => '',
		'values' => array('300','400','700','800'),
		'labels' => array( __('300 (ligher)','fluida'), __('400 (normal)','fluida'), __('700 (bold)','fluida'), __('800 (bolder)','fluida') ),
		'desc' => '',
	'section' => 'fluida_fontwidget' ),
	array(
	'id' => 'fluida_fwtitle',
		'type' => 'font',
		'label' => '',
		'desc' => '',
	'section' => 'fluida_fontwidget' ),
	array(
	'id' => 'fluida_fwtitlegoogle',
		'type' => 'googlefont',
		'label' => '',
		'desc' => __("在上面的字段中插入 Google 字体名称/标识符以覆盖所选字体。","fluida"),
		'input_attrs' => array( 'placeholder' => __('or enter Google Font','fluida') ),
	'section' => 'fluida_fontwidget' ),

	array(
	'id' => 'fluida_fwcontentsize',
		'type' => 'select',
		'label' => __('Widget Content','fluida'),
		'values' => cryout_gen_values( 80, 120, 10, array('um'=>'%') ),
		'desc' => '',
	'section' => 'fluida_fontwidget' ),
	array(
	'id' => 'fluida_fwcontentweight',
		'type' => 'select',
		'label' => '',
		'values' => array('300','400','700','800'),
		'labels' => array( __('300 (ligher)','fluida'), __('400 (normal)','fluida'), __('700 (bold)','fluida'), __('800 (bolder)','fluida') ),
		'desc' => '',
	'section' => 'fluida_fontwidget' ),
	array(
	'id' => 'fluida_fwcontent',
		'type' => 'font',
		'label' => '',
		'desc' => '',
	'section' => 'fluida_fontwidget' ),
	array(
	'id' => 'fluida_fwcontentgoogle',
		'type' => 'googlefont',
		'label' => '',
		'desc' => __("在上面的字段中插入 Google 字体名称/标识符以覆盖所选字体。","fluida"),
		'input_attrs' => array( 'placeholder' => __('or enter Google Font','fluida') ),
	'section' => 'fluida_fontwidget' ),

	array( // content fonts
	'id' => 'fluida_ftitlessize',
		'type' => 'select',
		'label' => __('Post/Page Titles','fluida'),
		'values' => cryout_gen_values( 130, 300, 10, array('um'=>'%') ),
		'desc' => '',
	'section' => 'fluida_fontcontent' ),
	array(
	'id' => 'fluida_ftitlesweight',
		'type' => 'select',
		'label' => '',
		'values' => array('300','400','700','800'),
		'labels' => array( __('300 (ligher)','fluida'), __('400 (normal)','fluida'), __('700 (bold)','fluida'), __('800 (bolder)','fluida') ),
		'desc' => '',
	'section' => 'fluida_fontcontent' ),
	array(
	'id' => 'fluida_ftitles',
		'type' => 'font',
		'label' => '',
		'desc' => '',
	'section' => 'fluida_fontcontent' ),
	array(
	'id' => 'fluida_ftitlesgoogle',
		'type' => 'googlefont',
		'label' => '',
		'desc' => __("在上面的字段中插入 Google 字体名称/标识符以覆盖所选字体。","fluida"),
		'input_attrs' => array( 'placeholder' => __('or enter Google Font','fluida') ),
	'section' => 'fluida_fontcontent' ),

	array(
	'id' => 'fluida_fheadingssize',
		'type' => 'select',
		'label' => __('Headings','fluida'),
		'values' => cryout_gen_values( 100, 150, 10, array('um'=>'%') ),
		'desc' => '',
	'section' => 'fluida_fontcontent' ),
	array(
	'id' => 'fluida_fheadingsweight',
		'type' => 'select',
		'label' => '',
		'values' => array('300','400','700','800'),
		'labels' => array( __('300 (ligher)','fluida'), __('400 (normal)','fluida'), __('700 (bold)','fluida'), __('800 (bolder)','fluida') ),
		'desc' => '',
	'section' => 'fluida_fontcontent' ),
	array(
	'id' => 'fluida_fheadings',
		'type' => 'font',
		'label' => '',
		'desc' => '',
	'section' => 'fluida_fontcontent' ),
	array(
	'id' => 'fluida_fheadingsgoogle',
		'type' => 'text',
		'label' => '',
		'desc' => __("在上面的字段中插入 Google 字体名称/标识符以覆盖所选字体。","fluida"),
		'input_attrs' => array( 'placeholder' => __('or enter Google Font','fluida') ),
	'section' => 'fluida_fontcontent' ),

	array( // formatting
	'id' => 'fluida_lineheight',
		'type' => 'select',
		'label' => __('行高','fluida'),
		'values' => cryout_gen_values( 1.0, 2.4, 0.2, array('um'=>'em') ),
		'desc' => __(" ","fluida"),
	'section' => 'fluida_textformatting' ),
	array(
	'id' => 'fluida_textalign',
		'type' => 'select',
		'label' => __('文本对齐','fluida'),
		'values' => array( "Default" , "Left" , "Right" , "Justify" , "Center" ),
		'labels' => array( __("Default","fluida"), __("Left","fluida"), __("Right","fluida"), __("Justify","fluida"), __("Center","fluida") ),
		'desc' => __("这会覆盖帖子和页面中的文本对齐方式。将“默认”保留为浏览器默认值。","fluida"),
	'section' => 'fluida_textformatting' ),
	array(
	'id' => 'fluida_paragraphspace',
		'type' => 'select',
		'label' => __('段落间距','fluida'),
		'values' => cryout_gen_values( 0.5, 1.6, 0.1, array('um'=>'em', 'pre'=>array('0.0em') ) ),
		'desc' => __("选择段落之间的间距。","fluida"),
	'section' => 'fluida_textformatting' ),
	array(
	'id' => 'fluida_parindent',
		'type' => 'select',
		'label' => __('段落缩进','fluida'),
		'values' => cryout_gen_values( 0, 2, 0.5, array('um'=>'em') ),
		'desc' => __("选择段落的缩进。","fluida"),
	'section' => 'fluida_textformatting' ),

	//////////////////////////////////////////////////// Structure ////////////////////////////////////////////////////

	array(
	'id' => 'fluida_breadcrumbs',
		'type' => 'select',
		'label' => __('面包屑','fluida'),
		'values' => array( 1, 0 ),
		'labels' => array( __("Enable","fluida"), __("Disable","fluida") ),
		'desc' => __("在内容顶部显示面包屑。面包屑是一种导航形式，可以跟踪您在站点内的位置。","fluida"),
	'section' => 'fluida_contentstructure' ),
	array(
	'id' => 'fluida_pagination',
		'type' => 'select',
		'label' => __('分页','fluida'),
		'values' => array( 1, 0 ),
		'labels' => array( __("Enable","fluida"), __("Disable","fluida") ),
		'desc' => __("显示分页编号。","fluida"),
	'section' => 'fluida_contentstructure' ),
	array(
	'id' => 'fluida_contenttitles',
		'type' => 'select',
		'label' => __('页面/类别标题','fluida'),
		'values' => array( 1, 2, 3, 0 ),
		'labels' => array( __('Always Visible','fluida'), __('Hide on Pages','fluida'), __('Hide on Categories','fluida'), __('Always Hidden','fluida') ),
		'desc' => __("控制标题在页面、类别和/或档案是否可见","fluida"),
	'section' => 'fluida_contentstructure' ),
	array(
	'id' => 'fluida_totop',
		'type' => 'select',
		'label' => __('返回顶部按钮','fluida'),
		'values' => array( 'fluida-totop-normal', 'fluida-totop-fixed', 'fluida-totop-disabled' ),
		'labels' => array( __("Bottom of page","fluida"), __("In footer","fluida"), __("Disabled","fluida") ),
		'desc' => __('控制“返回顶部”按钮出现的位置。',"fluida"),
	'section' => 'fluida_contentstructure' ),
	array(
	'id' => 'fluida_tables',
		'type' => 'select',
		'label' => __('表格样式','fluida'),
		'values' => array( 'fluida-no-table', 'fluida-clean-table', 'fluida-stripped-table', 'fluida-bordered-table' ),
		'labels' => array( __("No border","fluida"), __("Clean","fluida"), __("Stripped","fluida"), __("Bordered","fluida") ),
		'desc' => __('控制表格边框外观。',"fluida"),
	'section' => 'fluida_contentstructure' ),
	array(
	'id' => 'fluida_normalizetags',
		'type' => 'select',
		'label' => __('云标签样式','fluida'),
		'values' => array( 0, 1 ),
		'labels' => array( __("Size Emphasis","fluida"), __("Uniform Boxes","fluida") ),
		'desc' => __('控制云标签的外观。',"fluida"),
	'section' => 'fluida_contentstructure' ),
array(
		'id' => 'fluida_copyright',
		'type' => 'textarea',
		'label' => __( '自定义页脚文本', 'fluida' ),
		'desc' => __("插入将出现在页脚中的自定义文本或基本 HTML 代码。 <br /> 您可以使用 HTML 插入链接、图像和特殊字符。","fluida"),
		'section' => 'fluida_contentstructure' ),

	//////////////////////////////////////////////////// Graphics ////////////////////////////////////////////////////

	array(
	'id' => 'fluida_elementborder',
		'type' => 'checkbox',
		'label' => __('边框','fluida'),
		'desc' => '',
	'section' => 'fluida_contentgraphics' ),
	array(
	'id' => 'fluida_elementshadow',
		'type' => 'checkbox',
		'label' => __('阴影','fluida'),
		'desc' => '',
	'section' => 'fluida_contentgraphics' ),
	array(
	'id' => 'fluida_elementborderradius',
		'type' => 'checkbox',
		'label' => __('圆角','fluida'),
		'desc' => __('这些效果适用于部分主题元素。','fluida'),
	'section' => 'fluida_contentgraphics' ),
	array(
	'id' => 'fluida_articleanimation',
		'type' => 'select',
		'label' => __('文章滚动动画','fluida'),
		'values' => array( 0, 1, 2, 3),
		'labels' => array( __("None","fluida"), __("Fade","fluida"), __("Scroll","fluida"), __("Grow","fluida") ),
		'desc' => __('选择在滚动页面时文章变得可见时如何为文章设置动画。',"fluida"),
	'section' => 'fluida_contentgraphics' ),

	//////////////////////////////////////////////////// Search Box ////////////////////////////////////////////////////

	array(
	'id' => 'fluida_searchboxmain',
		'type' => 'checkbox',
		'label' => __('将搜索添加到主菜单','fluida'),
		'desc' => '',
	'section' => 'fluida_searchbox' ),
	array(
	'id' => 'fluida_searchboxfooter',
		'type' => 'checkbox',
		'label' => __('添加搜索到页脚菜单','fluida'),
		'desc' => '',
	'section' => 'fluida_searchbox' ),

	//////////////////////////////////////////////////// Post Image ////////////////////////////////////////////////////

	array(
	'id' => 'fluida_image_style',
		'type' => 'radioimage',
		'label' => __('图片样式','fluida'),
		'choices' => array(
			'fluida-image-none' => array(
				'label' => __("无样式","fluida"),
				'url'   => '%s/admin/images/image-style-0.png'
			),
			'fluida-image-one' => array(
				'label' => __("样式 1","fluida"),
				'url'   => '%s/admin/images/image-style-1.png'
			),
			'fluida-image-two' => array(
				'label' => __("样式 2","fluida"),
				'url'   => '%s/admin/images/image-style-2.png'
			),
			'fluida-image-three' => array(
				'label' => __("样式 3","fluida"),
				'url'   => '%s/admin/images/image-style-3.png'
			),
			'fluida-image-four' => array(
				'label' => __("样式 4","fluida"),
				'url'   => '%s/admin/images/image-style-4.png'
			),
			'fluida-image-five' => array(
				'label' => __("样式 5","fluida"),
				'url'   => '%s/admin/images/image-style-5.png'
			),
		),
		'desc' => __("定义图像的边框样式。适用于帖子和页面中的无标题图像。","fluida"),
	'section' => 'fluida_postimage' ),
	array(
	'id' => 'fluida_caption_style',
		'type' => 'select',
		'label' => __('文章标题样式','fluida'),
		'values' => array( 'fluida-caption-zero', 'fluida-caption-one', 'fluida-caption-two' ),
		'labels' => array( __('Plain','fluida'), __('With Border','fluida'), __('With Background','fluida') ),
		'desc' => __("定义图像的标题样式。适用于带有说明文字的图像。 ","fluida"),
	'section' => 'fluida_postimage' ),


	//////////////////////////////////////////////////// Post Information ////////////////////////////////////////////////////

	array( // meta
	'id' => 'fluida_meta_author',
		'type' => 'checkbox',
		'label' => __("显示作者","fluida"),
		'desc' => '',
	'section' => 'fluida_metas' ),
	array(
	'id' => 'fluida_meta_date',
		'type' => 'checkbox',
		'label' => __("显示日期","fluida"),
		'desc' => '',
	'section' => 'fluida_metas' ),
	array(
	'id' => 'fluida_meta_time',
		'type' => 'checkbox',
		'label' => __("显示时间","fluida"),
		'desc' => '',
	'section' => 'fluida_metas' ),
	array(
	'id' => 'fluida_meta_category',
		'type' => 'checkbox',
		'label' => __("显示类别","fluida"),
		'desc' => '',
	'section' => 'fluida_metas' ),
	array(
	'id' => 'fluida_meta_tag',
		'type' => 'checkbox',
		'label' => __("显示标签","fluida"),
		'desc' => '',
	'section' => 'fluida_metas' ),
	array(
	'id' => 'fluida_meta_comment',
		'type' => 'checkbox',
		'label' => __("显示评论","fluida"),
		'desc' => __("选择要在帖子中显示的文章信息。","fluida"),
	'section' => 'fluida_metas' ),

	array( // comments
	'id' => 'fluida_comclosed',
		'type' => 'select',
		'label' => __('关闭评论','fluida'),
		'values' => array( 1, 2, 3, 0 ), // "Show" , "Hide in posts", "Hide in pages", "Hide everywhere"
		'labels' => array( __("Show","fluida"), __("Hide in posts","fluida"), __("Hide in pages","fluida"), __("Hide everywhere","fluida") ),
		'desc' => __("控制是否关闭评论，通常在禁用评论的页面和帖子上可见。","fluida"),
	'section' => 'fluida_comments' ),
	array(
	'id' => 'fluida_comdate',
		'type' => 'select',
		'label' => __('评论的日期格式','fluida'),
		'values' => array( 1, 2 ),
		'labels' => array( __("按发布时间","fluida"), __("发布时间间隔","fluida") ),
		'desc' => __("控制评论的日期格式。选择发布日期显示评论发布的日期， 时间间隔显示自评论发布以来经过的时间（例如：1 小时前、5 分钟前、2 天前）。","fluida"),
	'section' => 'fluida_comments' ),
	array(
	'id' => 'fluida_comlabels',
		'type' => 'select',
		'label' => __('评论字段标签','fluida'),
		'values' => array( 1, 2 ),
		'labels' => array( __("Placeholders","fluida"), __("Labels","fluida") ),
		'desc' => __("控制评论表单字段标签的外观。更改标签以更好地与评论相关的插件兼容。","fluida"),
	'section' => 'fluida_comments' ),
	array(
	'id' => 'fluida_comformwidth',
		'type' => 'number',
		'label' => __('评论表格宽度','fluida'),
		'desc' => __("以像素为单位。设置评论表单的最大宽度。输入 0 作为值会使注释表单全宽。","fluida"),
	'section' => 'fluida_comments' ),

	array( // excerpts
	'id' => 'fluida_excerpthome',
		'type' => 'select',
		'label' => __( '首页文章样式', 'fluida' ),
		'values' => array( 'excerpt', 'full' ),
		'labels' => array( __("简要","fluida"), __("全部显示","fluida") ),
		'desc' => __("控制帖子在主页上的外观。只适用于普通文章；其他帖子格式（旁白、图片、聊天、引用等）有其特定的格式。","fluida"),
	'section' => 'fluida_excerpts' ),
	array(
	'id' => 'fluida_excerptsticky',
		'type' => 'select',
		'label' => __( '首页置顶文章', 'fluida' ),
		'values' => array( 'excerpt', 'full' ),
		'labels' => array( __("继承","fluida"), __("全部显示","fluida") ),
		'desc' => __("控制首页置顶文章样式","fluida"),
	'section' => 'fluida_excerpts' ),
	array(
	'id' => 'fluida_excerptarchive',
		'type' => 'select',
		'label' => __( '类别或专题的文章样式', 'fluida' ),
		'values' => array( 'excerpt', 'full' ),
		'labels' => array( __("简要","fluida"), __("全部显示","fluida") ),
		'desc' => __("控制文章在专题、类别和搜索页面中的显示效果。仅适用于普通文章。","fluida"),
	'section' => 'fluida_excerpts' ),
	array(
	'id' => 'fluida_excerptlength',
		'type' => 'number',
		'label' => __( '摘录长度' , 'fluida' ),
		'desc' => __("摘录的字数。当使用摘录时，帖子将被截断为字数，并附加一个继续阅读链接以链接到完整的帖子页面。" , "fluida"),
	'section' => 'fluida_excerpts' ),
	array(
	'id' => 'fluida_excerptdots',
		'type' => 'text',
		'label' => __( '摘录后缀', 'fluida' ),
		'desc' => __("自动附加到摘录后的三个点“[...]”。","fluida"),
	'section' => 'fluida_excerpts' ),
	array(
	'id' => 'fluida_excerptcont',
		'type' => 'text',
		'label' => __( '继续阅读自定义', 'fluida' ),
		'desc' => __("自定义文章摘录的“继续阅读”链接文本。","fluida"),
	'section' => 'fluida_excerpts' ),

	//////////////////////////////////////////////////// Featured Images ////////////////////////////////////////////////////
	array(
	'id' => 'fluida_fpost',
		'type' => 'select',
		'label' => __( 'Featured Images', 'fluida' ),
		'values' => array( 1, 0 ),
		'labels' => array( __("Enabled","fluida"), __("Disabled","fluida") ),
		'desc' => '',
	'section' => 'fluida_featured' ),
	array(
	'id' => 'fluida_fauto',
		'type' => 'select',
		'label' => __( 'Auto Select Images From Posts Content', 'fluida' ),
		'values' => array( 1, 0 ),
		'labels' => array( __("Enabled","fluida"), __("Disabled","fluida") ),
		'desc' => __("Show the first image that you inserted in a post as a thumbnail. If there is a Featured Image selected for that post, it will have priority.","fluida"),
	'section' => 'fluida_featured' ),
/*	array(
	'id' => 'fluida_fwidth',
		'type' => 'number',
		'label' => __( 'Featured Image Width', 'fluida' ),
		'desc' => __(" ","fluida"),
	'section' => 'fluida_featured' ),*/
	array(
	'id' => 'fluida_fheight',
		'type' => 'number',
		'label' => __( 'Featured Image Height', 'fluida' ),
		'desc' => __("In pixels. The width is not configurable as it is site-width and layout dependent.<br><u style='color: #990000;'>Remember to regenerate your thumbnails after changing this value</u>" , "fluida"),
	'section' => 'fluida_featured' ),
	array(
	'id' => 'fluida_fresponsive',
		'type' => 'select',
		'values' => array( 0 , 1 ),
		'labels' => array( __("Cropped","fluida"), __("Responsive","fluida") ),
		'label' => __('Featured Image Responsiveness','fluida'),
		'desc' => __("Select how your featured image looks and behaves.<br>A <strong>Responsive</strong> featured image will scale depending on the viewed resolution, while a <strong>Cropped</strong> featured image will always have the configured height.","fluida"),
	'section' => 'fluida_featured' ),
	array(
	'id' => 'fluida_falign',
		'type' => 'select',
		'label' => __( 'Featured Image Alignment', 'fluida' ),
		'values' => array( "left top" , "left center", "left bottom", "right top", "right center", "right bottom", "center top", "center center", "center bottom" ),
		'labels' => array( __("Left Top","fluida"), __("Left Center","fluida"), __("Left Bottom","fluida"), __("Right Top","fluida"), __("Right Center","fluida"), __("Right Bottom","fluida"), __("Center Top","fluida"), __("Center Center","fluida"), __("Center Bottom","fluida") ),
		'desc' => __("Thumbnail image alignment. Only applies to cropped featured images.","fluida"),
	'section' => 'fluida_featured' ),

/*	array(
	'id' => 'fluida_fcrop',
		'type' => 'checkbox',
		'label' => __( 'Center cropping position', 'fluida' ),
		'desc' => __("By default featured images will be cropped top-aligned.","fluida"),
	'section' => 'fluida_featured' ),*/

	array(
	'id' => 'fluida_fheader',
		'type' => 'select',
		'label' => __('Featured Images in Header','fluida'),
		'values' => array( 1, 0 ),
		'labels' => array( __("Enable","fluida"), __("Disable","fluida") ),
		'desc' => __("Show featured image as header image for posts/pages that have a Featured Image set and if the image is at least 60% of the header image size.","fluida"),
	'section' => 'fluida_featured' ),

	//////////////////////////////////////////////////// Social Positions ////////////////////////////////////////////////////

	array(
	'id' => 'fluida_socials_header',
		'type' => 'checkbox',
		'label' => __( 'Display in Header', 'fluida' ),
		'desc' => '',
	'section' => 'fluida_socials' ),
	array(
	'id' => 'fluida_socials_footer',
		'type' => 'checkbox',
		'label' => __( 'Display in Footer', 'fluida' ),
		'desc' => '',
	'section' => 'fluida_socials' ),
	array(
	'id' => 'fluida_socials_left_sidebar',
		'type' => 'checkbox',
		'label' => __( 'Display in Left Sidebar', 'fluida' ),
		'desc' => '',
	'section' => 'fluida_socials' ),
	array(
	'id' => 'fluida_socials_right_sidebar',
		'type' => 'checkbox',
		'label' => __( 'Display in Right Sidebar', 'fluida' ),
		'desc' => sprintf( __( 'Select where social icons should be visible in.<br><br><strong>Social Icons are defined using the <a href="%1$s" target="_blank">social icons menu</a></strong>. Read the <a href="%2$s" target="_blank">theme documentation</a> on how to create a social menu.', 'fluida' ), 'nav-menus.php?action=locations', 'http://www.cryoutcreations.eu/fluida' ),
	'section' => 'fluida_socials' ),

	//////////////////////////////////////////////////// Miscellaneous ////////////////////////////////////////////////////

	array(
	'id' => 'fluida_customcss',
		'type' => 'textarea',
		'label' => __( 'Custom Theme CSS', 'fluida' ),
		'desc' => __("Insert your custom theme CSS. Styling declarations made here will override the theme's if they are specific enough.","fluida"),
	'section' => 'fluida_misc' ),
	array(
		'id' => 'fluida_customcss_notice',
		'type' => 'hint',
		'label' => '',
		'desc' => __("Since version 4.7 WordPress includes an Additional CSS field of its own. We recommend you switch to using that one for better options consistency.","fluida"),
		'require_fn' => 'wp_get_custom_css',
		'section' => 'fluida_misc' ),
	array(
	'id' => 'fluida_masonry',
		'type' => 'select',
		'label' => __('Masonry','fluida'),
		'values' => array( 1, 0 ),
		'labels' => array( __("Enable","fluida"), __("Disable","fluida") ),
		'desc' => __("Disable to troubleshoot compatibility with plugins that dynamically add content to post lists and change length.","fluida"),
	'section' => 'fluida_misc' ),
	array(
	'id' => 'fluida_defer',
		'type' => 'select',
		'label' => __('JS Defer loading','fluida'),
		'values' => array( 1, 0 ),
		'labels' => array( __("Enable","fluida"), __("Disable","fluida") ),
		'desc' => __("Disable to troubleshoot compatibility with JS scripts that appears to malfunction.","fluida"),
	'section' => 'fluida_misc' ),
	array(
	'id' => 'fluida_fitvids',
		'type' => 'select',
		'label' => __('FitVids','fluida'),
		'values' => array( 1, 0 ),
		'labels' => array( __("Enable","fluida"), __("Disable","fluida") ),
		'desc' => __("Disable to troubleshoot embedded video resize issues.","fluida"),
	'section' => 'fluida_misc' ),
	array(
	'id' => 'fluida_autoscroll',
		'type' => 'select',
		'label' => __('Autoscroll','fluida'),
		'values' => array( 1, 0 ),
		'labels' => array( __("Enable","fluida"), __("Disable","fluida") ),
		'desc' => '',
	'section' => 'fluida_misc' ),
	array(
	'id' => 'fluida_editorstyles',
		'type' => 'select',
		'label' => __('Editor Styles','fluida'),
		'values' => array( 1, 0 ),
		'labels' => array( __("Enable","fluida"), __("Disable","fluida") ),
		'desc' => __("Apply the theme's styles to the WordPress editor.","fluida"),
	'section' => 'fluida_misc' ),
	//////////////////////////////////////////////////// !!! DEVELOPER !!! ////////////////////////////////////////////////////
	// nothing for now

), // options

/* option=array(
	type: checkbox, select, textarea, input, function
	id: field_name or custom_function_name
	values: value_0, value_1, value_2 | true/false | number
	labels: __('Label 0','context'), ... | __('Enabled','context')/... |  number/__('Once','context')/...
	desc: html to be displayed at the question mark
	section: section_id

	array(
	'id' => '',
		'type' => '',
		'label' => '',
		'values' => array(  ),
		'labels' => array(  ),
		'desc' => '',
		'input_attrs' => array(  ),
		// conditionals
		'disable_if' => 'function_name',
		'require_fn' => 'function_name',
		'display_width' => '?????',
	'section' => '' ),

*/

/*** fonts ***/
'fonts' => array(

	'Preferred Theme Fonts'=> array(
					"Source Sans Pro/gfont",
					"Ubuntu/gfont",
					"Ubuntu Condensed/gfont",
					"Open Sans/gfont",
					"Open Sans Condensed:300/gfont",
					"Droid Sans/gfont",
					"Oswald/gfont",
					"Oswald Light/gfont",
					"Yanone Kaffeesatz Regular/gfont",
					"Yanone Kaffeesatz Light/gfont",
					),
	'Sans-Serif' => array(
					"Segoe UI, Arial, sans-serif",
					"Verdana, Geneva, sans-serif" ,
					"Geneva, sans-serif",
					"Helvetica Neue, Arial, Helvetica, sans-serif",
					"Helvetica, sans-serif" ,
					"Century Gothic, AppleGothic, sans-serif",
				    "Futura, Century Gothic, AppleGothic, sans-serif",
					"Calibri, Arian, sans-serif",
				    "Myriad Pro, Myriad,Arial, sans-serif",
					"Trebuchet MS, Arial, Helvetica, sans-serif" ,
					"Gill Sans, Calibri, Trebuchet MS, sans-serif",
					"Impact, Haettenschweiler, Arial Narrow Bold, sans-serif",
					"Tahoma, Geneva, sans-serif" ,
					"Arial, Helvetica, sans-serif" ,
					"Arial Black, Gadget, sans-serif",
					"Lucida Sans Unicode, Lucida Grande, sans-serif"
					),
	'Serif' => array(
					"Georgia, Times New Roman, Times, serif",
					"Times New Roman, Times, serif",
					"Cambria, Georgia, Times, Times New Roman, serif",
					"Palatino Linotype, Book Antiqua, Palatino, serif",
					"Book Antiqua, Palatino, serif",
					"Palatino, serif",
				    "Baskerville, Times New Roman, Times, serif",
 					"Bodoni MT, serif",
					"Copperplate Light, Copperplate Gothic Light, serif",
					"Garamond, Times New Roman, Times, serif"
					),
	'MonoSpace' => array(
					"Courier New, Courier, monospace" ,
					"Lucida Console, Monaco, monospace",
					"Consolas, Lucida Console, Monaco, monospace",
					"Monaco, monospace"
					),
	'Cursive' => array(
					"Lucida Casual, Comic Sans MS, cursive",
				    "Brush Script MT, Phyllis, Lucida Handwriting, cursive",
					"Phyllis, Lucida Handwriting, cursive",
					"Lucida Handwriting, cursive",
					"Comic Sans MS, cursive"
					)
	), // fonts

/*** google font option fields ***/
'google-font-enabled-fields' => array(
	'fluida_fgeneral',
	'fluida_fsitetitle',
	'fluida_fmenu',
	'fluida_fwtitle',
	'fluida_fwcontent',
	'fluida_ftitles',
	'fluida_fheadings',
	),

/*** landing page blocks icons ***/
'block-icons' => array(
	'no-icon',
	'users2', 'user', 'trophy', 'speedometer', 'screen-tablet', 'screen-smartphone', 'screen-desktop', 'plane', 'notebook', 'magic-wand', 'hourglass2', 'graduation', 'fire',
	'eyeglass', 'energy', 'chemistry', 'bell', 'badge', 'speech', 'puzzle', 'printer', 'present', 'pin', 'picture2', 'map', 'layers', 'globe', 'globe2', 'folder', 'feed',
	'drop', 'drawar', 'docs', 'directions', 'direction', 'cup2', 'compass', 'calculator', 'bubbles', 'briefcase', 'book-open', 'basket', 'bag', 'wrench', 'umbrella', 'tag',
	'support', 'share', 'share2', 'rocket', 'question', 'pie-chart2', 'pencil2', 'note', 'music-tone-alt', 'list2', 'like', 'home2', 'grid', 'graph', 'equalizer', 'dislike',
	'calender', 'bulb', 'chart', 'clock', 'envolope', 'flag', 'folder2', 'heart2', 'info', 'link', 'refresh', 'reload', 'settings', 'arrow-down', 'arrow-left', 'arrow-right',
	'arrow-up', 'paypal', 'home', 'apartment', 'data', 'cog', 'star', 'star-half', 'star-empty', 'paperclip', 'eye2', 'license', 'picture', 'book', 'bookmark', 'users', 'store',
	'calendar', 'keyboard', 'spell-check', 'screen', 'smartphone', 'tablet', 'laptop', 'laptop-phone', 'construction', 'pie-chart', 'gift', 'diamond', 'cup3', 'leaf', 'earth',
	'bullhorn', 'hourglass', 'undo', 'redo', 'sync', 'history', 'download', 'upload', 'bug', 'code', 'link2', 'unlink', 'thumbs-up', 'thumbs-down', 'magnifier', 'cross3', 'menu',
	'list', 'warning', 'question-circle', 'check', 'cross', 'plus', 'minus', 'layers2', 'text-format', 'text-size', 'hand', 'pointer-up', 'pointer-right', 'pointer-down',
	'pointer-left', 'heart', 'cloud', 'trash', 'user2', 'key', 'search', 'settings2', 'camera', 'tag2', 'bulb2', 'pencil', 'diamond2', 'location', 'eye', 'bubble', 'stack', 'cup',
	'phone', 'news', 'mail', 'news2', 'paperplane', 'params2', 'data2', 'megaphone', 'study', 'chemistry2', 'fire2', 'paperclip2', 'calendar2', 'wallet', 'toggle', 'layout', 'lock',
	'unlock', 'target', 'disc', 'microphone', 'play', 'cloud2', 'cloud-upload', 'cloud-download', 'plus2', 'minus2', 'check2', 'cross2'
	),

/*** ajax load more identifiers ***/
'theme_identifiers' => array(
	'load_more_optid' 			=> 'fluida_lpposts_more',
	'content_css_selector' 		=> '#lp-posts .lp-posts-inside',
	'pagination_css_selector' 	=>  '#lp-posts .navigation.pagination',
),

/************* widget areas *************/

'widget-areas' => array(
	'widget-area-left' => array(
		'name' => __( 'Sidebar Left', 'fluida' ),
		'before_widget' => '<section id="%1$s" class="widget-container %2$s">',
		'after_widget' => '</section>',
		'before_title' => '<h2 class="widget-title"><span>',
		'after_title' => '</span></h2>',
	),
	'widget-area-right' => array(
		'name' => __( 'Sidebar Right', 'fluida' ),
		'before_widget' => '<section id="%1$s" class="widget-container %2$s">',
		'after_widget' => '</section>',
		'before_title' => '<h2 class="widget-title"><span>',
		'after_title' => '</span></h2>',
	),
	'footer-widget-area' => array(
		'name' => __( 'Footer', 'fluida' ),
		'description' 	=> __('You can select how many widgets to show per row from Graphics &raquo; Layout.', 'fluida'),
		'before_widget' => '<section id="%1$s" class="widget-container %2$s"><div class="footer-widget-inside">',
		'after_widget' => '</div></section>',
		'before_title' => '<h2 class="widget-title"><span>',
		'after_title' => '</span></h2>',
	),
	'content-widget-area-before' => array(
		'name' => __( 'Content Before', 'fluida' ),
		'before_widget' => '<section id="%1$s" class="widget-container %2$s">',
		'after_widget' => '</section>',
		'before_title' => '<h2 class="widget-title"><span>',
		'after_title' => '</span></h2>',
	),
	'content-widget-area-after' => array(
		'name' => __( 'Content After', 'fluida' ),
		'before_widget' => '<section id="%1$s" class="widget-container %2$s">',
		'after_widget' => '</section>',
		'before_title' => '<h2 class="widget-title"><span>',
		'after_title' => '</span></h2>',
	),
	'widget-area-header' => array(
		'name' => __( 'Header', 'fluida' ),
		'before_widget' => '<section id="%1$s" class="widget-container %2$s">',
		'after_widget' => '</section>',
		'before_title' => '<h2 class="widget-title"><span>',
		'after_title' => '</span></h2>',
	),
), // widget-areas


); // $fluida_big

// FIN
