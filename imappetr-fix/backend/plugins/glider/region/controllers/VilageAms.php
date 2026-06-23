<?php namespace Glider\Region\Controllers;

use BackendMenu;
use Backend\Classes\Controller;
use Glider\Region\Models\Vilage;
use Glider\Region\Models\Ams;

/**
 * VilageAms Back-end Controller
 *
 * Одностраничный интерфейс: слева список сёл, справа — список АМС
 * выбранного села (несколько строк: АМС + высота мачты, плюс пустые
 * визуальные поля "статус"/"координаты" без сохранения в БД).
 * Переключение между сёлами без перезагрузки страницы (AJAX).
 * Полностью собственная реализация — без RelationController,
 * чтобы избежать конфликтов stateful relation-виджета с AJAX.
 */
class VilageAms extends Controller
{
    public $implement = [];

    public function __construct()
    {
        parent::__construct();

        BackendMenu::setContext('Glider.Region', 'region', 'vilageAms');
    }

    /**
     * Главная страница — рендерит layout с двумя колонками.
     */
    public function index()
    {
        $this->pageTitle = 'АМС нас.пункт';

        $this->vars['vilages'] = Vilage::with('region')
            ->orderBy('name')
            ->get();

        $this->vars['allAms'] = Ams::orderBy('title')->get();

        $firstVilage = $this->vars['vilages']->first();
        $this->vars['selectedVilage'] = $firstVilage;
    }

    /**
     * AJAX: загрузить панель АМС для выбранного села.
     */
    public function onSelectVilage()
    {
        $vilageId = (int) post('vilage_id');
        $vilage   = Vilage::findOrFail($vilageId);

        $this->vars['selectedVilage'] = $vilage;
        $this->vars['allAms'] = Ams::orderBy('title')->get();

        return [
            'ams_panel' => $this->makePartial('ams_panel'),
        ];
    }
    
    public function onSaveAms()
    {
        $vilageId = (int) post('vilage_id');
        $vilage   = Vilage::findOrFail($vilageId);

        $amsIds  = (array) post('ams_id', []);
        $heights = (array) post('height', []);

        // Сначала удаляем все старые связи этого села
        $vilage->ams()->detach();

        // Потом добавляем заново
        foreach ($amsIds as $i => $amsId) {
            $amsId = (int) $amsId;
            if (!$amsId) continue;
            $height = isset($heights[$i]) ? trim($heights[$i]) : null;
            $vilage->ams()->attach($amsId, [
                'height' => $height !== '' ? $height : null
            ]);
        }

        \Flash::success('АМС сохранены для «' . $vilage->name . '»');

        $this->vars['selectedVilage'] = $vilage;
        $this->vars['allAms'] = Ams::orderBy('title')->get();

        return [
            '#ams-panel' => $this->makePartial('ams_panel'),
        ];
    }
}