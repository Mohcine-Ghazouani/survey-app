<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class Survey extends Model
{
    protected $fillable = [
        'age',
        'date',
        'language',
        'level',
        'teacher_name',
    ];

    public function __construct(array $attributes = [])
    {
        // Every question in config/survey.php is a column on this table.
        $this->fillable = array_merge($this->fillable, array_keys(self::questions()));

        parent::__construct($attributes);
    }

    /**
     * All questions from config/survey.php, keyed by column name.
     */
    public static function questions(): array
    {
        return Arr::collapse(Arr::pluck(config('survey.sections'), 'questions'));
    }
}
