<?php 
  function image_upload($file) {
    $upload_ok = 1;
    $result = array();
    $message = '';

    $file_name = $file['name'];
    $temp_location = $file['tmp_name'];
    $file_size = $file['size'];

    $file_ext = explode('.', $file_name);
    $file_ext = strtolower(end($file_ext));
    $allowed_ext = array('jpg', 'png', 'gif', 'jpeg');

    if ($file_size > 500000) {
      $message .= 'Sorry, your file is too large. (Max. 500KB) ';
      $upload_ok = 0;
    }

    if(!in_array($file_ext, $allowed_ext)){
      $message .= 'Only JPG, JPEG, PNG & GIF files are allowed. ';
      $upload_ok = 0;
    }

    if ($upload_ok == 0) {
      $message .= 'Sorry, your file was not uploaded. ';
      $result['status'] = false;
    } else {
      $new_name = date('YmdHis'). '.' . $file_ext;
      $upload_destination = '../assets/images/thumbnails/'. $new_name;

      if (move_uploaded_file($temp_location, $upload_destination)) {
        $message .= $new_name;
        $result['status'] = true;
      } else{
        $message .= 'Sorry, there was an error uploading your file. ';
        $result['status'] = false;
      }
    }

    $result['message'] = $message;
    return $result;
  }