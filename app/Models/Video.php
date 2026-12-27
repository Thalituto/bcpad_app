<?php

namespace App\Models;

use App\Observers\VideoObserver;
use Database\Factories\VideoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'url'])]
#[ObservedBy([VideoObserver::class])]
class Video extends Model
{
    /** @use HasFactory<VideoFactory> */
    use HasFactory;
}
