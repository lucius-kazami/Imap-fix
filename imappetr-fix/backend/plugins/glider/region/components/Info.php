<?php namespace Glider\Region\Components;

use Cms\Classes\ComponentBase;
use Glider\Region\Models\Genus;
use Glider\Region\Models\Habitat;
use Glider\Region\Models\Monument;
use Glider\Region\Models\Page;
use Glider\Region\Models\Person;
use Glider\Region\Models\Region;
use Glider\Region\Models\Vilage;

class Info extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name'        => 'info Component',
            'description' => 'No description provided yet...'
        ];
    }

    public function onRun()
    {
        $this->prepareVars();
    }

    public function prepareVars()
    {
        $region_id = post('region', $default = false);
        if ($region_id)
        {
            $region = Region::find($region_id);
            $this->page['article_title'] = $region->title;
            $this->page['description']   = $region->description;
            //echo $vilage->history;

        }

        $vilage_id = post('vilage', $default = false);
        if ($vilage_id)
        {
            $vilage = Vilage::find($vilage_id);
            $f = true;
            while ($f) {
                if (substr($vilage->comment, 0, 4) == "<br>") {
                    $vilage->comment = substr($vilage->comment, 4);
                } else {
                    $f = false;
                };
            }
            $this->page['article_title'] = $vilage->name;
            //echo $vilage->history;
            $this->page['article_history'] = $vilage->history;
            $this->page['article_toponimika'] = $vilage->toponimika;
            $this->page['artcile_images'] = $vilage->images;
            $this->page['artcile_providers'] = $vilage->providers;
            
            $this->page['vilage'] = $vilage;
            $this->page['ams'] = $vilage->ams;
            $facts = $vilage->facts->map(function ($item) {return $item->id;})->toArray();
            $this->page['plans'] = $vilage->plans->map(function ($item) use ($facts){
                if (in_array($item->id, $facts)) {
                    $item->fact = 'исполнено';
                } else {
                    $item->fact = 'запланировано';
                }

                return $item;
            });
        }

        $person_id = post('person', $default = false);
        if ($person_id)
        {
            $person = Person::with('vilage.region')->find($person_id);
            //

            $this->page['article_title']        = $person->fio;
            $this->page['mainPhotoSrc']         = $person->main_image['path'];
            $this->page['mainPhotoAlt']         = $person->main_image['alt'];
            if ($person->date_of_birth != '0000-00-00')
            $this->page['birthDate']            = $person->date_of_birth;
            $this->page['description']          = $person->description;
            $this->page['personVilages']        = $person->vilage->pluck('name')->implode(', ');
            $this->page['personRegions']        = $person->vilage->pluck('region')->pluck('title')->unique()->implode(', ');
            $this->page['artcile_images']       = $person->images;
        }

        $monument_id = post('monument', $default = false);
        if ($monument_id)
        {

            $monument = Monument::find($monument_id);
            //dd($monument->toArray());
            $this->page['article_title']        = $monument->title;
            $this->page['description']          = $monument->description;
            $this->page['mainPhotoSrc']         = $monument->image['path'];
            $this->page['mainPhotoAlt']         = $monument->image['alt'];
            $this->page['artcile_images']       = $monument->images;
        }

        $animal_id = post('animal', $default = false);
        if($animal_id)
        {
            $animal = Genus::find($animal_id);
            //dd($animal->toArray());
            $this->page['article_title']        = $animal->title;
            $this->page['article_title_lat']    = $animal->title_lat;
            $this->page['description']          = $animal->description;
            $this->page['habitat']              = $animal->habitat;
            $this->page['link']                 = $animal->link;
        }

        $page_id = post('page', $default=false);
        if ($page_id)
        {
            $pageId = post('page', $default = 0);


            $page_res = Page::find($pageId);
            $this->page['article_title'] = $page_res->title;
            //dd($this->page['article_title']);
            $this->page['description']  = $page_res->description;

        }

        $habitat_id = post('habitat', $default=false);
        if ($habitat_id)
        {
            $habitat = Habitat::with('genus.categoryofgenus')->find($habitat_id);
            //dd($habitat->genus->toArray());
            $arrGenus = [];
            foreach ($habitat->genus as $genus)
            {
//                dd(isset($arrGenus[$genus->categoryofgenus_id]));
                if (!isset($arrGenus[$genus->categoryofgenus_id])) $arrGenus[$genus->categoryofgenus_id] = ['name' => $genus->categoryofgenus->title];
                $tt  = str_replace('<p>', '', $genus->title_lat);
                $tt  = str_replace('</p>', '', $tt);
                $arrGenus[$genus->categoryofgenus_id]['items'][] = [
                    'id'    => $genus->id,
                    'genusTitle' => $genus->title,
                    'genusLat'   => htmlspecialchars($tt),
                ];
            }
            $this->page['article_title'] = $habitat->title;
            $this->page['description']   = $habitat->description;
            $this->page['arrGenus'] = $arrGenus;
        }

        $act = post('act', $default = false);
        if ($act == 'search')
            $this->page = $this->Search();

    }

    public function Search()
    {
        $search = mb_strtolower(post('search'));
//        dd(mb_mb_strtolower (post('search')));
        if (!empty($search)) {
//        $regions = Region::where('title', 'like', '%'.$search.'%')->get();
            $regions = [];
            Region::all()->each(function ($item) use (&$regions, $search) {
                if (stristr(mb_strtolower($item->title), $search)) {
                    $regions[] = [
                        'title' => $item->title,
                        'id'    => $item->id
                        //'desc'  => $item->description,
                    ];
                }
//            elseif (stristr($item->description, $search)){
//                $regions[]=[
//                    'title' => $item->title,
//                    //'desc'  => $item->description,
//                ];
//            }

            });

            $vilages = [];
            Vilage::all()->each(function ($item) use (&$vilages, $search) {
                if (stristr(mb_strtolower($item->name), $search)) {
                    $vilages[] = [
                        'title' => $item->name,
                        'region' => $item->region->title,
                        'id'    => $item->id,
                        'coordinate' => $item->	coordinate
                        //'desc'  => $item->description,
                    ];
                }
//            elseif (stristr($item->description, $search)){
//                $vilages[]=[
//                    'title' => $item->name,
//                    //'desc'  => $item->description,
//                ];
//            }

            });
            //dd($search);
            $persons = [];
            Person::all()->each(function ($item) use (&$persons, $search) {
                if (stristr(mb_strtolower($item->fio), $search)) {
                    $persons[] = [
                        'title' => $item->fio,
                        'id'    => $item->id
                        //'desc'  => $item->description,
                    ];
                }
//            elseif (stristr($item->description, $search)){
//                $persons[]=[
//                    'title' => $item->fio,
//                    //'desc'  => $item->description,
//                ];
//            }

            });

            $monuments = [];
            Monument::all()->each(function ($item) use (&$monuments, $search) {
                if (stristr(mb_strtolower($item->title), $search)) {
                    $monuments[] = [
                        'title' => $item->title,
                        'id'    => $item->id
                        //'desc'  => $item->description,
                    ];
                }
//            elseif (stristr($item->description, $search)){
//                $persons[]=[
//                    'title' => $item->fio,
//                    //'desc'  => $item->description,
//                ];
//            }

            });

            $animals = [];
            Genus::all()->each(function ($item) use (&$animals, $search) {
                if (stristr(mb_strtolower($item->title), $search)) {
                    $animals[] = [
                        'title' => $item->title,
                        'id'    => $item->id
                        //'desc'  => $item->description,
                    ];
                }
//            elseif (stristr($item->description, $search)){
//                $persons[]=[
//                    'title' => $item->fio,
//                    //'desc'  => $item->description,
//                ];
//            }

            });
            $habitats = [];
            Habitat::all()->each(function ($item) use (&$habitats, $search) {
                if (stristr(mb_strtolower($item->title), $search)) {
                    $habitats[] = [
                        'title' => $item->title,
                        'id'    => $item->id
                        //'desc'  => $item->description,
                    ];
                }
//            elseif (stristr($item->description, $search)){
//                $persons[]=[
//                    'title' => $item->fio,
//                    //'desc'  => $item->description,
//                ];
//            }

            });
            $results = [
                'regions' => $regions,
                'vilages' => $vilages,
                'persons' => $persons,
                'monuments' => $monuments,
                'animals' => $animals,
                'habitats' => $habitats
            ];
            $this->page['searchResults'] = $results;

        } else $this->page['searchResults'] = 'empty';
    }

    public function defineProperties()
    {
        return [];
    }
}
