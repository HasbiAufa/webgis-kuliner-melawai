<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contact extends CI_Controller {

    public function index()
    {
        // Data kontak diedit di application/config/kontak.php
        $this->config->load('kontak', TRUE);

        $data = array(
            'judul'   => 'Contact Us - Melawai Eats',
            'kontak'  => $this->config->item('kontak'),
            'content' => 'contact'
        );
        $this->load->view('layout/viewunion', $data, FALSE);
    }
}
