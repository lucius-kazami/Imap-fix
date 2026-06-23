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
    public $hasMany = [
        'planStatuses' => [
            VilagePlanStatus::class,
            'key' => 'vilage_id',
        ],
    ];
    public $belongsTo = [
        'region' => [
            Region::class,
            'table' => 'glider_region_regions',
            'key' => 'region_id'
        ],
    ];
    public $belongsToMany = [
        'providers' => [
            'Glider\Region\Models\TypeProvider',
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

    /**
     * Returns plan/fact assignments for this village grouped by year.
     * Structure: [year => ['planned' => [plan_id, ...], 'fact' => [plan_id, ...]]]
     */
    public function getPlanStatusesByYear()
    {
        $result = [];
        foreach (VilagePlanStatus::$availableYears as $year) {
            $result[$year] = [
                'planned' => [],
                'fact' => [],
            ];
        }

        $statuses = $this->planStatuses;
        foreach ($statuses as $status) {
            if (!isset($result[$status->year])) {
                continue;
            }
            $result[$status->year][$status->status][] = $status->plan_id;
        }

        return $result;
    }

    /**
     * Saves plan/fact statuses for this village for a single year.
     * $plannedIds and $factIds are arrays of plan_id values.
     * Any plan_id present in both arrays is treated as "fact" (fact wins).
     */
    public function savePlanStatusesForYear($year, array $plannedIds, array $factIds)
    {
        $factIds = array_values(array_unique(array_map('intval', $factIds)));
        $plannedIds = array_values(array_unique(array_diff(
            array_map('intval', $plannedIds),
            $factIds
        )));

        VilagePlanStatus::where('vilage_id', $this->id)
            ->where('year', $year)
            ->delete();

        $rows = [];
        foreach ($plannedIds as $planId) {
            $rows[] = [
                'vilage_id' => $this->id,
                'plan_id' => $planId,
                'year' => $year,
                'status' => VilagePlanStatus::STATUS_PLANNED,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        foreach ($factIds as $planId) {
            $rows[] = [
                'vilage_id' => $this->id,
                'plan_id' => $planId,
                'year' => $year,
                'status' => VilagePlanStatus::STATUS_FACT,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (!empty($rows)) {
            VilagePlanStatus::insert($rows);
        }
    }

    /**
     * Returns a Collection of Plan models marked as "planned" for this
     * village in the given year, read from the new vilage_plan_status table.
     * Interface-compatible with the old belongsToMany relations
     * (->count(), ->map(fn($item) => $item->title), ->pluck('id'), etc.)
     */
    public function plansForYear($year)
    {
        $planIds = VilagePlanStatus::where('vilage_id', $this->id)
            ->where('year', $year)
            ->where('status', VilagePlanStatus::STATUS_PLANNED)
            ->pluck('plan_id');

        return Plan::whereIn('id', $planIds)->get();
    }

    /**
     * Same as plansForYear(), but for "fact" (delivered) status.
     */
    public function factsForYear($year)
    {
        $factIds = VilagePlanStatus::where('vilage_id', $this->id)
            ->where('year', $year)
            ->where('status', VilagePlanStatus::STATUS_FACT)
            ->pluck('plan_id');

        return Plan::whereIn('id', $factIds)->get();
    }
}