<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'cover_image',
        'price',
        'published_date',
        '_deleted'
    ];

    protected $casts = [
        '_deleted' => 'boolean',
    ];

    protected $appends = ['cover_image_url'];
    public const COVER_IMAGE = 'uploads/books/cover_image/';

    protected static function booted()
    {
        static::addGlobalScope('active', function (Builder $builder) {
            $builder->where('_deleted', 0);
        });
    }

    public function softDelete()
    {
        return $this->update(['_deleted' => 1]);
    }

    protected function getCoverImageUrlAttribute(){
        return asset(self::COVER_IMAGE.$this->cover_image);
    }
}
