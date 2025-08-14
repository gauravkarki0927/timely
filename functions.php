<?php
function uploadFiles($files){
    if($files['pimage']['name'][0] == ""){
        return "Please select atleast one file";
    }

    $folder = "uploads/";

    $names = $files['pimage']['name'];
    $temp_names = $files['pimage']['tmp_name'];
    
    $files_array = array_combine($temp_names, $names);

    foreach($files_array as $temp_folder => $image_name){
        move_uploaded_file($temp_folder, $folder.$image_name);
    }
    return "Success";
}
?>