<?php 

class WM_LMS_METABOX {
    function __construct(){
        add_action("cmb2_admin_init", [ $this,"register_chapter_metabox"] );
        add_action("cmb2_admin_init", [ $this,"register_course_metabox"] );
    } 
    

    public function get_chapters() {
    $chapters = get_posts([
        'post_type'      => 'chapter',
        'numberposts'    => -1,       // get all chapters
        'post_status'    => 'publish', // only published chapters
        'orderby'        => 'title',
        'order'          => 'ASC',
    ]);
    $options = [];
    if( $chapters ) {
        foreach($chapters as $chapter) {
            $options[$chapter->ID] = $chapter->post_title;
        }
    }
    return $options;
}

    function register_chapter_metabox(){ 
        $cmb = new_cmb2_box( [
            'id'            => 'chapter-details',
            'title'         => __( 'Chapter Details', 'cmb2' ),
            'object_types'  => array( 'chapter' ), // Custom Post Type
            'context'       => 'normal',
            'priority'      => 'high',
            'show_names'    => true,
        ] );

        // ===== EPISODES REPEATER =====
        $ep_group = $cmb->add_field([
            'id'          => 'episodes',
            'type'        => 'group',
            'options'     => [
                'group_title'   => __( 'Episode {#}', 'cmb2' ), // {#} will be episode number
                'add_button'    => __( 'Add Another Episode', 'cmb2' ),
                'remove_button' => __( 'Remove Episode', 'cmb2' ),
                'sortable'      => true,
                'closed'        => true,
            ],
        ]);

        // Episode Title
        $cmb->add_group_field( $ep_group, [
            'name' => 'Episode Title',
            'id'   => 'episode_title',
            'type' => 'text',
        ]);

        // Video Type (Dropdown)
        $cmb->add_group_field( $ep_group, [
            'name'    => 'Video Type',
            'id'      => 'video_type',
            'type'    => 'select',
            'options' => [
                'youtube' => 'YouTube',
                'vimeo'   => 'Vimeo',
                'mp4'     => 'MP4 Upload/Link',
                'other'   => 'Other',
            ],
        ]);

        // Video URL
        $cmb->add_group_field( $ep_group, [
            'name' => 'Video URL',
            'id'   => 'video_url',
            'type' => 'text_url',
        ]);

        // Note Link
        $cmb->add_group_field( $ep_group, [
            'name' => 'Note Link',
            'id'   => 'note_link',
            'type' => 'text_url',
        ]);

        // Resource Link
        $cmb->add_group_field( $ep_group, [
            'name' => 'Resource Link',
            'id'   => 'resource_link',
            'type' => 'text_url',
        ]);
    }

    function register_course_metabox() {   
         $cmb = new_cmb2_box( [
            'id'            => 'course-details',
            'title'         => __( 'Course Details', 'cmb2' ),
            'object_types'  => array( 'course' ), // Custom Post Type
            'context'       => 'normal',
            'priority'      => 'high',
            'show_names'    => true,
        ] );

        // ===== EPISODES REPEATER =====
        $chapter_group = $cmb->add_field([
            'id'          => 'chapters',
            'type'        => 'group',
            'options'     => [
                'group_title'   => __( '{#}', 'cmb2' ), // {#} will be episode number
                'add_button'    => __( 'Add Another Chapter', 'cmb2' ),
                'remove_button' => __( 'Remove Chapter', 'cmb2' ),
                'sortable'      => true,
                'closed'        => true,
            ],
        ]);

        $cmb->add_group_field( $chapter_group, [
            'name'    => 'Select Chapter',
            'id'      => 'select_chapter',
            'type'    => 'select',
            'options_cb' => [$this, 'get_chapters'],
        ]);
           
    }
}

new WM_LMS_METABOX();
