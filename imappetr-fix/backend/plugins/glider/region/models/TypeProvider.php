<?php namespace Glider\Region\Models;

use Model;

/**
 * typeProvider Model
 */
class TypeProvider extends Model
{
    use \October\Rain\Database\Traits\Validation;

    /**
     * @var string The database table used by the model.
     */
    public $table = 'glider_region_type_providers';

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
    public $rules = [
        'communication_id' => 'required',
    ];

    /**
     * @var array Attributes to be cast to native types
     */
    protected $casts = [];

    /**
     * @var array Attributes to be cast to JSON
     */
    protected $jsonable = [];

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
    public $belongsTo = [
        'communication' => [
            TypeCommunication::class,
            'key' => 'communication_id'
        ]
    ];
    public $belongsToMany = [
        'vilages' => [
            Vilage::class,
            'table'    => 'glider_region_vilage_type_provider',
            'key'      => 'type_provider_id',
            'otherKey' => 'vilage_id'
        ]
    ];
    public $morphTo = [];
    public $morphOne = [];
    public $morphMany = [];
    public $attachOne = [];
    public $attachMany = [];

    public static function getCountVilages($prov, $region = false)
    {
        return $region ? TypeProvider::find($prov)->vilages()->where('region_id', $region)->count() :
            TypeProvider::find($prov)->vilages()->count();
    }

    public static function noInet($region) {
        //dd(Vilage::doesntHave('providers')->count());
        return $region ?
            Vilage::where('region_id', $region)->doesntHave('providers')->count() : Vilage::doesntHave('providers')->count();
    }

}
