<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {

    public function index()
    {
        // Data anggota diedit di application/config/profil.php
        $this->config->load('profil', TRUE);

        $data = array(
            'judul'   => 'Profile - Melawai Eats',
            'tim'     => $this->config->item('tim', 'profil'),
            'content' => 'profile'
        );
        $this->load->view('layout/viewunion', $data, FALSE);
    }
}
