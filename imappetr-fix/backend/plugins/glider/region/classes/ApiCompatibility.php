<?php

namespace Glider\Region\Classes;

use Glider\Region\Models\Region;
use Glider\Region\Models\Vilage;
use Glider\Region\Models\VillagesLine;
use Glider\Region\Models\TypeProvider;
use Response;

class ApiCompatibility
{
    public function getPlaces($lang = null)
    {
        $villages = Vilage::with(['region', 'providers'])->get();
        $places = [];

        foreach ($villages as $village) {
            $provider = $village->providers->first();
            $description = $village->history ?: $village->toponimika ?: $village->comment ?: '';

            $places[] = [
                'id' => $village->id,
                'slug' => $this->slugify($village->name),
                'name' => $village->name,
                'description' => strip_tags($description),
                'location_id' => $village->region_id,
                'location_name' => optional($village->region)->title,
                'category_id' => optional($provider)->id,
                'category_name' => optional($provider)->title,
                'poster' => null,
                'images' => [],
                'address' => $village->kato,
                'coordinate' => $village->coordinate,
                'type' => 'village',
            ];
        }

        return Response::json($places);
    }

    public function getCategories($lang = null)
    {
        $providers = TypeProvider::all();
        $categories = [];

        foreach ($providers as $provider) {
            $categories[] = [
                'id' => $provider->id,
                'slug' => $this->slugify($provider->title),
                'name' => $provider->title,
            ];
        }

        return Response::json($categories);
    }

    public function getLocations($lang = null)
    {
        $regions = Region::all();
        $locations = [];

        foreach ($regions as $region) {
            $locations[] = [
                'id' => $region->id,
                'slug' => $this->slugify($region->title),
                'name' => $region->title,
                'type' => 'settlement',
            ];
        }

        return Response::json($locations);
    }

    public function getRoutes($lang = null)
    {
        $lines = VillagesLine::with('region')->get();
        $routes = [];

        foreach ($lines as $line) {
            $routes[] = [
                'id' => $line->id,
                'slug' => $this->slugify($line->name),
                'name' => $line->name,
                'description' => strip_tags($line->history ?: ''),
                'difficulty' => 'easy',
                'poster' => null,
                'images' => [],
                'data' => $this->buildRouteData($line),
                'region' => optional($line->region)->title,
            ];
        }

        return Response::json($routes);
    }

    protected function buildRouteData($line)
    {
        $coordinates = $this->parseLineCoordinates($line->coordinate);
        if (empty($coordinates)) {
            return [];
        }

        return [[
            'geometry' => [
                'type' => 'LineString',
                'coordinates' => $coordinates,
            ],
            'type' => 'car',
            'build_method' => 'direct',
            'points' => [],
        ]];
    }

    protected function parseLineCoordinates($coordinateString)
    {
        if (!$coordinateString || !is_string($coordinateString)) {
            return [];
        }

        $pairs = explode(';', $coordinateString);
        $coordinates = [];

        foreach ($pairs as $pair) {
            $pair = trim($pair);
            if ($pair === '') {
                continue;
            }

            $parts = explode(',', $pair);
            if (count($parts) !== 2) {
                continue;
            }

            $coordinates[] = [
                floatval(trim($parts[0])),
                floatval(trim($parts[1])),
            ];
        }

        return $coordinates;
    }

    protected function slugify($text)
    {
        $text = mb_strtolower((string) $text, 'UTF-8');
        $text = preg_replace('/[^\pL\d]+/u', '-', $text);
        $text = trim($text, '-');

        if (class_exists('Transliterator')) {
            $transliterated = transliterator_transliterate('Any-Latin; Latin-ASCII', $text);
            if ($transliterated !== false && $transliterated !== null) {
                $text = $transliterated;
            }
        } else {
            $transliterated = @iconv('UTF-8', 'ASCII//TRANSLIT', $text);
            if ($transliterated !== false) {
                $text = $transliterated;
            }
        }

        $text = preg_replace('/[^-\w]+/', '', $text);
        $text = trim($text, '-');

        return $text ?: 'item-' . uniqid();
    }
}
