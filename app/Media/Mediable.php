<?php

namespace App\Media;

use Illuminate\Database\Eloquent\Relations\MorphMany;

interface Mediable
{
    public function media(): MorphMany;
    public function addMedia($file, $collectionName = null, $attribtues = []);
    public function getMedia($collectionName = null);
}