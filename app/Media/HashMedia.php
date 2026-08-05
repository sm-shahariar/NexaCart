<?php

namespace App\Media;

use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HashMedia
{
    public $disk_name = 'public';

    public function getDiskName()
    {
        return $this->disk_name ?? config('filesystems.default');
    }

    //Define the polymorphic relation
    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'model');
    }


    //Add media to the model and upload to the storage
    public function addMedia($file, $collectionName = null, $attributes = [])
    {
        if (! $this->exists) {
            throw new \Exception('The model must be saved before adding media');
        }

        try {

            //Store the file and get file path
            $filePath = $file->store('media', $this->getDiskName());

            $this->media()->create(array_merge(
                $attributes,
                [
                    'collection_name' => $collectionName,
                    'model_id' => $this->id,
                    'model_type' => static::class,
                    'file_path' => $filePath,
                    'file_type' => $file->getClientMimeType(),
                ]
            ));
        } catch (\Exception $e) {
            throw new \Exception('Error uploading file: ' . $e->getMessage());
        }
    }


    //Get media from the model
    public function getMedia($collectionName = null)
    {
        $query = $this->media();

        if ($collectionName) {
            $query->where('collection_name', $collectionName);
        }

        return $query->get()->toArray();
    }


    //Retrive media url
    public function getUrl($collectionName = null)
    {
        try {

            $mediaCollect = collect($this->media)->filter(fn($media) => $collectionName ? $media->collection_name == $collectionName : true)->values();

            $media = $mediaCollect->map(function ($media) {
                return (object) [
                    'id' => $media->id,
                    'url' => Storage::disk($this->disk_name)->url($media->file_path),
                ];
            })->toArray();

            return $media ?? [];
        } catch (\Exception $e) {
            throw new \Exception('Failed to retrive media url: ' . $e->getMessage());
        }
    }


    //Retrive media first url
    public function getFirstUrl($collectionName = null)
    {
        try {

            if ($collectionName) {
                $query = collect($this->media)->where('collection_name', $collectionName);
            } else {
                $query = collect($this->media);
            }

            $media = $query->first();

            return $media ? Storage::disk($this->disk_name)->url($media->file_path) : null;
        } catch (\Exception $e) {
            return  $e->getMessage();
        }
    }

    // Delete Media
    public function deleteMedia($mediaId = null)
    {
        if ($mediaId) {
            $media = $this->media()->findOrFail($mediaId);
        } else {
            $media = $this->media()->first();
        }

        if ($media && $media->file_path) {
            Storage::disk($this->disk_name)->delete($media->file_path);
            $media->delete();
        }
    }

    // Delete statically media
    protected static function booted()
    {
        static::deleting(function ($model) {
            $model->media()->each(function ($media){
                $media->delete();
            });
        });
    }

    //Delete Media collection 
    public function deleteMediaCollection($collectionName = null)
    {
        $mediaItems = $this->media()->where('collection_name', $collectionName)->get();

        foreach ($mediaItems as $media) {
            if($media->file_path) {
                Storage::disk($this->disk_name)->delete($media->file_path);
            }
            $media->delete();
        }
    }
}
