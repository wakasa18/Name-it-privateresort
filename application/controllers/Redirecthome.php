<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Redirecthome extends CI_Controller
{
    public function index()
    {
        redirect(base_url('index.php/resort'));
    }
}