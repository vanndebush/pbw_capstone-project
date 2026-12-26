<?php
  const THUMBNAIL_DIR = __DIR__ . '/../assets/images/thumbnails/';
  const GALLERY_DIR = __DIR__ . '/../assets/images/galleries/';
  const MAX_IMAGE_SIZE = 500000;

  function upload_image($file, $folder = THUMBNAIL_DIR) {
    $allowed_types = [
      IMAGETYPE_JPEG => 'jpg',
      IMAGETYPE_PNG => 'png',
      IMAGETYPE_GIF => 'gif',
    ];

    $too_large = in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true);

    if ($too_large || $file['size'] > MAX_IMAGE_SIZE) {
      return ['status' => false, 'message' => 'Ukuran gambar terlalu besar (maks. 500 KB).'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
      return ['status' => false, 'message' => 'Gambar gagal diunggah.'];
    }

    $image_info = @getimagesize($file['tmp_name']);
    $extension = $allowed_types[$image_info[2] ?? 0] ?? null;

    if ($extension === null) {
      return ['status' => false, 'message' => 'File harus berupa gambar JPG, PNG, atau GIF.'];
    }

    $file_name = uniqid(date('YmdHis') . '-') . '.' . $extension;

    if (!move_uploaded_file($file['tmp_name'], $folder . $file_name)) {
      return ['status' => false, 'message' => 'Gambar gagal disimpan.'];
    }

    return ['status' => true, 'file_name' => $file_name];
  }

  function image_exists($file_name, $folder = THUMBNAIL_DIR) {
    return !empty($file_name) && is_file($folder . basename($file_name));
  }

  function delete_image($file_name, $folder = THUMBNAIL_DIR) {
    if (image_exists($file_name, $folder)) unlink($folder . basename($file_name));
  }