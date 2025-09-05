<?php 

class WM_LMS_CPT{
    function __construct(){
          // CPT
        add_action("init", [ $this,"register_course_post_type"] );
        add_action("init", [ $this,"register_chapter_post_type"] );
        // Course Single Page
        add_filter("single_template", [ $this,"load_single_course_template"] );  
    }

    function register_course_post_type(){   
        register_post_type('course', args: [
            'labels' => [ 
                'name' => __('Courses', 'wm-lms'),
                'singular_name' => __('Course', 'wm-lms'),
                'add_new_item' => __('Add New Course', 'wm-lms'),
                'edit_item' => __('Edit Course', 'wm-lms'),
                'new_item' => __('New Course', 'wm-lms'),
                'view_item' => __('View Course', 'wm-lms'),
                'search_items' => __('Search Course', 'wm-lms'),
                'not_found' => __('No Course found', 'wm-lms'),
            ],
            'public' => true,
            'has_archive' => true,
            'rewrite' => ['slug' => 'course'], 
            'supports' => ['title', 'excerpt' , 'thumbnail'],            
            'menu_icon' => 'dashicons-book-alt',
            'show_in_rest' => true,
        ]);
    }

    function register_chapter_post_type(){   
    register_post_type('chapter', [
        'labels' => [ 
            'name' => __('Chapters', 'wm-lms'),
            'singular_name' => __('Chapter', 'wm-lms'),
            'add_new_item' => __('Add New Chapter', 'wm-lms'),
            'edit_item' => __('Edit Chapter', 'wm-lms'),
            'new_item' => __('New Chapter', 'wm-lms'),
            'view_item' => __('View Chapter', 'wm-lms'),
            'search_items' => __('Search Chapter', 'wm-lms'),
            'not_found' => __('No Chapter found', 'wm-lms'),
        ],
        'public' => false,
        'has_archive' => true,
        'rewrite' => ['slug' => 'chapter'], 
        'supports' => ['title', 'excerpt'],        
        'show_ui' => true,    
        'menu_icon' => 'dashicons-book',
        'show_in_rest' => true,
    ]);
}

    public function load_single_course_template($template){
        global $post;
        if($post->post_type == 'course'){
            $template = plugin_dir_path( __FILE__ ) .'../frontend/single-course.php';
            return $template;
        }
    }

}

new WM_LMS_CPT();