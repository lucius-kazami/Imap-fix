<?php namespace Glider\Region\Models;

use Model;

/**
 * VilagePlanStatus Model
 *
 * Single source of truth for "which connection type is planned or
 * already delivered (fact) in a given village, for a given year".
 *
 * Replaces all of the old per-year plan/fact tables with one flexible
 * structure: vilage_id + plan_id + year + status ('planned' | 'fact').
 *
 * A unique constraint on (vilage_id, plan_id, year) guarantees that
 * a given connection type can only have ONE status per village per year.
 */
class VilagePlanStatus extends Model
{
    const STATUS_PLANNED = 'planned';
    const STATUS_FACT = 'fact';

    /**
     * @var string The database table used by the model.
     */
    public $table = 'glider_region_vilage_plan_status';

    /**
     * @var array Guarded fields
     */
    protected $guarded = ['*'];

    /**
     * @var array Fillable fields
     */
    protected $fillable = ['vilage_id', 'plan_id', 'year', 'status'];

    /**
     * Fixed list of selectable years. Extend this array manually
     * when a new year needs to become available in the admin UI.
     */
    public static $availableYears = [2023, 2024, 2025, 2026, 2027];

    /**
     * @var array Relations
     */
    public $belongsTo = [
        'vilage' => [
            Vilage::class,
            'key' => 'vilage_id',
        ],
        'plan' => [
            Plan::class,
            'key' => 'plan_id',
        ],
    ];
}