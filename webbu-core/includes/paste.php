<?php
defined('ABSPATH') || exit;

add_action('admin_enqueue_scripts',function($hook){
    $screen=get_current_screen();
    if(!in_array($hook,['post.php','post-new.php'],true)||!$screen||$screen->post_type!=='wb_device') return;
    $deps=$screen->is_block_editor()?['wp-blocks','wp-data','wp-rich-text','wp-block-editor']:['jquery'];
    wp_enqueue_script('ml-paste',plugins_url('paste.js',__FILE__),$deps,WBC_PLUGIN_VERSION,true);
    wp_enqueue_style('ml-paste',plugins_url('paste.css',__FILE__),[],WBC_PLUGIN_VERSION);
});

// Only clean tables marked by the paste tool. Keep all surrounding Gutenberg bytes intact.
function ml_clean_technical_tables($html){
    if(strpos($html,'ml-technical')===false) return $html;
    $cell=['rowspan'=>true,'colspan'=>true,'scope'=>true];
    $allow=['table'=>['class'=>true],'th'=>$cell,'td'=>$cell]+array_fill_keys(
        ['thead','tbody','tfoot','tr','caption','strong','em','sup','sub','br'],[]);
    $parts=wp_html_split($html);
    $marked=false;$depth=0;$out='';$buffer='';
    foreach($parts as $i=>$part){
        if($i%2){
            if(preg_match('~^<figure\b~i',$part)) $marked=str_contains($part,'ml-technical');
            if(preg_match('~^</figure\b~i',$part)) $marked=false;
            if(preg_match('~^<table\b~i',$part) && ($depth||$marked||str_contains($part,'ml-technical'))) $depth++;
            if($depth && preg_match('~^</table\b~i',$part) && --$depth===0){
                $out.=wp_kses($buffer.$part,$allow);
                $buffer='';$marked=false;
                continue;
            }
        }
        if($depth) $buffer.=$part;
        else $out.=$part;
    }
    return $out.wp_kses($buffer,$allow);
}
add_filter('wp_insert_post_data',function($data){
    if($data['post_type']==='wb_device' && str_contains($data['post_content'],'ml-technical'))
        $data['post_content']=wp_slash(ml_clean_technical_tables(wp_unslash($data['post_content'])));
    return $data;
});
