<?php

namespace App\Models;
use MongoDB\Laravel\Eloquent\Model;

/**
 * @property string $title
 */
class Movie extends Model
{

    protected $connection = 'mongodb';
    protected $fillable = ['title', 'year', 'runtime', 'imdb', 'plot'];
}
