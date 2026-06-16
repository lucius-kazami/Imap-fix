<?php namespace Glider\Region\Models;

use Glider\Region\Controllers\Regions;
use BackendAuth;
use Model;

/**
 * VillagesLine Model
 */
class VillagesLine extends Model
{
    use \October\Rain\Database\Traits\Validation;

    /**
     * @var string The database table used by the model.
     */
    public $table = 'glider_region_vilages_lines';
    public $implement = [
        'RainLab.Translate.Behaviors.TranslatableModel'
    ];
    public $translatable = ['name', 'history', 'toponimika'];

    protected $jsonable = ['images'];

    /**
     * @var array Guarded fields
     */
    protected $guarded = ['*'];

    /**
     * @var array Fillable fields
     */
    protected $fillable = [];

    /**
     * @var array Validation rules for attributes
     */
    public $rules = [];

    /**
     * @var array Attributes to be cast to native types
     */
    protected $casts = [];

    /**
     * @var array Attributes to be cast to JSON
     */


    /**
     * @var array Attributes to be appended to the API representation of the model (ex. toArray())
     */
    protected $appends = [];

    /**
     * @var array Attributes to be removed from the API representation of the model (ex. toArray())
     */
    protected $hidden = [];

    /**
     * @var array Attributes to be cast to Argon (Carbon) instances
     */
    protected $dates = [
        'created_at',
        'updated_at'
    ];

    /**
     * @var array Relations
     */
    public $hasOne = [];
    public $hasMany = [];
    public $hasOneThrough = [];
    public $hasManyThrough = [];
    public $belongsTo = [
        'region' => [
            Region::class,
            'table' => 'glider_region_regions',
            'key' => 'region_id'
        ],
    ];
    public $belongsToMany = [
        // 'persons' => [
        //     Person::class,
        //     'table' => 'glider_region_person_vilage'
        // ],
        // 'monument' => [
        //     Monument::class,
        //     'table' => 'glider_region_monuments_vilage'
        // ],
        'providers' => [
            TypeProvider::class,
            'table'    => 'glider_region_vilage_type_provider',
            'key'      => 'vilage_id',
            'otherKey' => 'type_provider_id'
        ],
        'ams' => [
            Ams::class,
            'table' => 'glider_region_vilage_ams',
            'key'      => 'vilage_id',
            'otherKey' => 'ams_id',
            'pivot' => ['height']
        ],
        'plans' => [
            Plan::class,
            'table' => 'glider_region_vilages_plans',
            'key'      => 'vilage_id',
            'otherKey' => 'plan_id',
        ],
        'facts' => [
            Plan::class,
            'table' => 'glider_region_facts_plans',
            'key'      => 'vilage_id',
            'otherKey' => 'plan_id',
        ],
        'plans2023' => [
            Plan::class,
            'table' => 'glider_region_vilages_plans',
            'key'      => 'vilage_id',
            'otherKey' => 'plan_id_2023',
        ],
        'facts2023' => [
            Plan::class,
            'table' => 'glider_region_facts_plans',
            'key'      => 'vilage_id',
            'otherKey' => 'plan_id_2023',
        ],

    ];
    public $morphTo = [];
    public $morphOne = [];
    public $morphMany = [];
    public $attachOne = [];
    public $attachMany = [];

    public function scopeGetByRegion($query, $values)
    {
        return $query->whereHas('region', function ($q) use($values) {
            return $q->whereIn('id', $values);
        });
    }
}
