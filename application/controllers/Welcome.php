<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function index()
	{
		//$this->load->view('welcome_message');
		$this->view->config([
			'js' => [
				'site' => [
					'pages/index'
				]
				],
			'title' => "Best IVF Treatment Centre | Fertility Clinic in Kolkata - IRM",
			'metas' => array(
				'name' => array(
					'title' => 'Best IVF Treatment Centre | Fertility Clinic in Kolkata - IRM',
					'keywords' => 'IRM is the best fertility centre in Kolkata. We provide advanced fertility
					treatment &amp; services like IVF, IUI, ICSI &amp; test tube baby. Book an appointment now!',
					'description' => 'IRM is the best fertility centre in Kolkata. We provide advanced fertility
					treatment &amp; services like IVF, IUI, ICSI &amp; test tube baby. Book an appointment now!'
				)
			)
		])->render();
	}
}
