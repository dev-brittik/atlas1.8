<?php

namespace App\Traits;

trait HandleFiles
{

    protected static function bootHandleFiles()
    {
        static::deleting(function ($model) {
            if (isset($model->files) && is_array($model->files)) {
                foreach ($model->files as $field) {
                    if (! empty($model->$field)) {
                        remove_file($model->$field);
                    }
                }
            }
        });

        static::updating(function ($model) {
            if (isset($model->files) && is_array($model->files)) {
                foreach ($model->files as $field) {
                    if ($model->isDirty($field) && ! empty($model->getOriginal($field))) {
                        remove_file($model->getOriginal($field));
                    }
                }
            }
        });
    }
}