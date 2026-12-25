<?php
  const THUMBNAIL_DIR = __DIR__ . '/../assets/images/thumbnails/';
  const MAX_IMAGE_SIZE = 500000;

  function upload_image($file) {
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

    if (!move_uploaded_file($file['tmp_name'], THUMBNAIL_DIR . $file_name)) {
      return ['status' => false, 'message' => 'Gambar gagal disimpan.'];
    }

    return ['status' => true, 'file_name' => $file_name];
  }

  function image_exists($file_name) {
    return !empty($file_name) && is_file(THUMBNAIL_DIR . basename($file_name));
  }

  function delete_image($file_name) {
    if (image_exists($file_name)) unlink(THUMBNAIL_DIR . basename($file_name));
  }