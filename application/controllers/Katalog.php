<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Katalog extends CI_Controller {

    public function index()
    {
        $kuliner = array();
        $jsonPath    = FCPATH . 'assets/kuliner_melawai.json';
        $geojsonPath = FCPATH . 'assets/kuliner_melawai.geojson';

        if (file_exists($jsonPath)) {
            $raw = file_get_contents($jsonPath);
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $kuliner = $decoded;
            }
        } elseif (file_exists($geojsonPath)) {
            $raw = file_get_contents($geojsonPath);
            $decoded = json_decode($raw, true);
            if (isset($decoded['features']) && is_array($decoded['features'])) {
                foreach ($decoded['features'] as $f) {
                    $props = (isset($f['properties']) && is_array($f['properties'])) ? $f['properties'] : array();
                    if (isset($f['geometry']['coordinates'][0], $f['geometry']['coordinates'][1])) {
                        if (!isset($props['lng'])) $props['lng'] = $f['geometry']['coordinates'][0];
                        if (!isset($props['lat'])) $props['lat'] = $f['geometry']['coordinates'][1];
                    }
                    $kuliner[] = $props;
                }
            }
        }

        // Urutkan berdasarkan field "no"
        usort($kuliner, function($a, $b) {
            return ((int)($a['no'] ?? 0)) <=> ((int)($b['no'] ?? 0));
        });

        $data = array(
            'judul'        => 'Daftar Kuliner - Melawai Eats',
            'kuliner_list' => $kuliner,
            'content'      => 'katalog'
        );
        $this->load->view('layout/viewunion', $data, FALSE);
    }
}
/* End of file Katalog.php */