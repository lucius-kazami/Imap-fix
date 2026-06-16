<?php namespace Glider\Region\Models;

use Glider\Region\Controllers\Regions;
use Model;
use BackendAuth;

/**
 * Vilage Model
 */
class Vilage extends Model
{
    /**
     * @var string The database table used by the model.
     */
    public $table = 'glider_region_vilages';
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
     * @var array Relations
     */
    public $hasOne = [];
    public $hasMany = [];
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
        //     ],
        // 'monument' => [
        //     Monument::class,
        //     'table' => 'glider_region_monuments_vilage'
        //     ],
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
        // 'plans2023' => [
        //     Plan::class,
        //     'table' => 'glider_region_vilages_plans',
        //     'key'      => 'vilage_id',
        //     'otherKey' => 'plan_id_2023',
        // ],
        // 'facts2023' => [
        //     Plan::class,
        //     'table' => 'glider_region_facts_plans',
        //     'key'      => 'vilage_id',
        //     'otherKey' => 'plan_id_2023',
        // ],
        'plans2023' => [
            Plan::class,
            'table' => 'glider_region_villages_plans2023',
            'key'      => 'vilage_id',
            'otherKey' => 'plan_id',
        ],
        'facts2023' => [
            Plan::class,
            'table' => 'glider_region_facts_plans2023',
            'key'      => 'vilage_id',
            'otherKey' => 'plan_id',
        ],
        'plans2024' => [
            Plan::class,
            'table' => 'glider_region_villages_plans2024',
            'key'      => 'vilage_id',
            'otherKey' => 'plan_id',
        ],
        'facts2024' => [
            Plan::class,
            'table' => 'glider_region_facts_plans2024',
            'key'      => 'vilage_id',
            'otherKey' => 'plan_id',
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
