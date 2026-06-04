<?php namespace Glider\Region\Models;

use Model;

/**
 * Region Model
 */
class Region extends Model
{
    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];

    public $translatable = ['title', 'description'];



    /**
     * @var string The database table used by the model.
     */
    public $table = 'glider_region_regions';

    /**
     * @var array Guarded fields
     */
    protected $guarded = ['*'];

    /**
     * @var array Fillable fields
     */
    protected $fillable = [];

    /**
     * @var array Relations
     */
    public $hasOne = [];
    public $hasMany = [
        'vilage' => Vilage::class
    ];
    public $belongsTo = [];
    // public $belongsToMany = [
    //     'habitat' => [
    //         Habitat::class,
    //         'table' => 'glider_region_habitats_region'
    //         ]
    // ];
    public $morphTo = [];
    public $morphOne = [];
    public $morphMany = [];
    public $attachOne = [];
    public $attachMany = [];

    public function getPersons()
    {
        //dd($this->vilage()->with('persons.categoryofperson')->get());
    }
}
