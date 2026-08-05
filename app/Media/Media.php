<?php

namespace App\Media;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Media extends Model
{
    use HasFactory;

    public static $disk_name = 'public';
    protected $appends = ['full_url'];

    protected $fillable = 
    [
        'model_type',
        'model_id',
        'collection_name',
        'file_type',
        'file_path',
        'tags',
    ];


    public function getFullUrlAttribute()
    {
        return Storage::disk(Media::$disk_name)->url($this->attribute('file_path'));
    }


    public function mediable()
    {
        return $this->morphTo();
    }


    protected static function booted()
    {
        static::deleteing(function ($media)
        {
            Storage::disk(Media::$disk_name)->delete($media->file_path);
        });
    }
}
