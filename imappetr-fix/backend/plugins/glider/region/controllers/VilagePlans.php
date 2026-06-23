<?php namespace Glider\Region\Controllers;

use BackendMenu;
use Backend\Classes\Controller;
use Glider\Region\Models\Vilage;
use Glider\Region\Models\VilagePlanStatus;
use Glider\Region\Models\Plan;

/**
 * VilagePlans Back-end Controller
 *
 * Одностраничный интерфейс: слева список сёл, справа — планы выбранного села.
 * Переключение между сёлами и годами без перезагрузки страницы (AJAX).
 */
class VilagePlans extends Controller
{
    // Убираем ListController и FormController — делаем всё вручную
    public $implement = [];

    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Glider.Region', 'region', 'vilagePlans');
    }

    /**
     * Главная страница — рендерит layout с двумя колонками.
     */
    public function index()
    {
        $this->pageTitle = 'Планы нас.пункт';

        $this->vars['vilages'] = Vilage::with('region')
            ->orderBy('name')
            ->get();

        $this->vars['years']   = VilagePlanStatus::$availableYears;
        $this->vars['allPlans'] = Plan::orderBy('title')->get();

        // Первое село выбрано по умолчанию (если есть)
        $firstVilage = $this->vars['vilages']->first();
        $this->vars['selectedVilage']   = $firstVilage;
        $this->vars['statusesByYear']   = $firstVilage
            ? $firstVilage->getPlanStatusesByYear()
            : [];
    }

    /**
     * AJAX: загрузить панель планов для выбранного села.
     * Вызывается при клике на село в списке.
     */
    public function onSelectVilage()
    {
        $vilageId = (int) post('vilage_id');
        $vilage   = Vilage::findOrFail($vilageId);

        $this->vars['selectedVilage'] = $vilage;
        $this->vars['years']          = VilagePlanStatus::$availableYears;
        $this->vars['allPlans']        = Plan::orderBy('title')->get();
        $this->vars['statusesByYear']  = $vilage->getPlanStatusesByYear();

        // Возвращаем только правую панель
        return [
            '#plans-panel' => $this->makePartial('plans_panel'),
        ];
    }

    /**
     * AJAX: сохранить планы текущего года для текущего села.
     * Вызывается при нажатии "Сохранить".
     */
    public function onSavePlans()
    {
        $vilageId = (int) post('vilage_id');
        $vilage   = Vilage::findOrFail($vilageId);

        foreach (VilagePlanStatus::$availableYears as $year) {
            $plannedIds = (array) post("plan_status_planned_{$year}", []);
            $factIds    = (array) post("plan_status_fact_{$year}", []);
            $vilage->savePlanStatusesForYear($year, $plannedIds, $factIds);
        }

        // Flash-сообщение OctoberCMS
        \Flash::success('Планы сохранены для «' . $vilage->name . '»');

        // Обновляем правую панель с актуальными данными
        $this->vars['selectedVilage'] = $vilage;
        $this->vars['years']          = VilagePlanStatus::$availableYears;
        $this->vars['allPlans']        = Plan::orderBy('title')->get();
        $this->vars['statusesByYear']  = $vilage->getPlanStatusesByYear();

        return [
            '#plans-panel' => $this->makePartial('plans_panel'),
        ];
    }
}