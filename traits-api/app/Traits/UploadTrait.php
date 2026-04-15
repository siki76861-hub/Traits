<?php

namespace App\Traits;

trait UploadTrait
{
    public function uploadFile($file, $folder = 'uploads')
    {
        return $file->store($folder, 'public');
    }
}
