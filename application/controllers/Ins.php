<?php

class Ins extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
    }

    public function about_us(){
        $this->view->config([
            'title' => "About Us | IVF, IUI, ICSI and Infertility Treatment in Kolkata",
			'metas' => array(
				'name' => array(
					'title' => 'About Us | IVF, IUI, ICSI and Infertility Treatment in Kolkata',
					'keywords' => 'We helped more than 3000 to 3500 new patients are turned up every
                    year and 20 to 30 Doctors are enrolled for training program each year from all over the
                    country.',
					'description' => 'We helped more than 3000 to 3500 new patients are turned up every
                    year and 20 to 30 Doctors are enrolled for training program each year from all over the
                    country.'
				)
			)
        ])->render();
    }
    public function services(){
        $this->view->render();
    }
    public function our_team(){
        $this->view->config([
            'title' => "Our Team | Infertility Treatment | IRM Kolkata",
			'metas' => array(
				'name' => array(
					'title' => 'Our Team | Infertility Treatment | IRM Kolkata',
					'keywords' => 'IRM is one of the best IVF centre and fertility clinics in Kolkata. We Have Some of the best IVF doctors including Dr Manjushree Chakravarty, Dr. Ratna Chattopadhyay and so many.',
					'description' => 'IRM is one of the best IVF centre and fertility clinics in Kolkata. We Have Some of the best IVF doctors including Dr Manjushree Chakravarty, Dr. Ratna Chattopadhyay and so many.'
				)
			)
        ])->render();
    }
    public function useful_info(){
        $this->view->config([
            'title' => "Useful Information | Best IVF centre | IRM Kolkata",
			'metas' => array(
				'name' => array(
					'title' => 'Useful Information | Best IVF centre | IRM Kolkata',
					'keywords' => 'IRM is a pioneer institute for the treatment of infertile couple usually with the help of Assisted Reproductive Techniques by a well-coordinated team of experienced and dedicated members.',
					'description' => 'IRM is a pioneer institute for the treatment of infertile couple usually with the help of Assisted Reproductive Techniques by a well-coordinated team of experienced and dedicated members.'
				)
			)
        ])->render();
    }
    public function founder(){
        $this->view->config([
            'title' => "Founder |IVF Treatment | IRM Kolkata",
			'metas' => array(
				'name' => array(
					'title' => 'Founder |IVF Treatment | IRM Kolkata',
					'keywords' => 'Dr. Baidyanath Chakravarty has great interest in reconstructive surgery for various anomalies of the genital tract. His contribution for reconstructive surgery for cervico-vaginal atresia is recognized all over the world.',
					'description' => 'Dr. Baidyanath Chakravarty has great interest in reconstructive surgery for various anomalies of the genital tract. His contribution for reconstructive surgery for cervico-vaginal atresia is recognized all over the world.'
				)
			)
        ])->render();
    }

    public function bulletin(){
        $data = array();
        $this->view->config([
            'title' => "Bulletin | Best IUI Center | IRM Kolkata",
			'metas' => array(
				'name' => array(
					'title' => 'Bulletin | Best IUI Center | IRM Kolkata',
					'keywords' => 'To publish scientific bulletin quarterly was a dream of Prof B.N Chakravarty with original research papers and work statement of IRM. We are carrying the legacy and publishing the 3-4 bulletins per year.',
					'description' => 'To publish scientific bulletin quarterly was a dream of Prof B.N Chakravarty with original research papers and work statement of IRM. We are carrying the legacy and publishing the 3-4 bulletins per year.'
				)
			)
        ])->render($data);
    }
    public function research(){
        $this->view->config([
            'title' => "Research | IVF Treatment Centre | IRM Kolkata",
			'metas' => array(
				'name' => array(
					'title' => 'Research | IVF Treatment Centre | IRM Kolkata',
					'keywords' => 'The Institute of Reproductive Medicine (IRM) in Kolkata is committed to improving patient care and increasing the chances of parenthood through extensive research activities.',
					'description' => 'The Institute of Reproductive Medicine (IRM) in Kolkata is committed to improving patient care and increasing the chances of parenthood through extensive research activities.'
				)
			)
        ])->render();
    }
    public function publication(){
        $this->view->render();
    }
    public function contact_us(){
        $this->view->config([
            'title' => "Contact Us | Top IVF Clinics | IRM Kolkata",
			'metas' => array(
				'name' => array(
					'title' => 'Contact Us | Top IVF Clinics | IRM Kolkata',
					'keywords' => 'IRM is one of the best IVF centre and fertility clinics in Kolkata. Find the Best Price for IVF with our reasonable IVF Treatment Costs in India.',
					'description' => 'IRM is one of the best IVF centre and fertility clinics in Kolkata. Find the Best Price for IVF with our reasonable IVF Treatment Costs in India.'
				)
			)
        ])->render();
    }
    public function iui_treatment_in_kolkata(){
        $this->view->config([
            'title' => "Best Iui Center In Kolkata| Iui Fertility Treatment Near Me",
			'metas' => array(
				'name' => array(
					'title' => 'Best Iui Center In Kolkata| Iui Fertility Treatment Near Me',
					'keywords' => 'Looking for the best iui centre in Kolkata? IUI treatment is the most successful infertility treatment in the current day. Book an appointment now!',
					'description' => 'Looking for the best iui centre in Kolkata? IUI treatment is the most successful infertility treatment in the current day. Book an appointment now!'
				)
			)
        ])->render();
    }
    public function infertility_treatment_in_kolkata(){
        $this->view->config([
            'title' => "Best Infertility Treatment | Infertility Institute in Kolkata",
			'metas' => array(
				'name' => array(
					'title' => 'Best Infertility Treatment | Infertility Institute in Kolkata',
					'keywords' => 'Are you looking for the best infertility treatment for men and women? We have experienced infertility doctors and provide dedicated fertility counselling to every couple.',
					'description' => 'Are you looking for the best infertility treatment for men and women? We have experienced infertility doctors and provide dedicated fertility counselling to every couple.'
				)
			)
        ])->render();
    }
	public function ivf_treatment_in_kolkata(){
		$this->view->config([
            'title' => "Best IVF Centre | IVF Doctor | IVF Treatment in Kolkata",
			'metas' => array(
				'name' => array(
					'title' => 'Best IVF Centre | IVF Doctor | IVF Treatment in Kolkata',
					'keywords' => 'Find the best IVF centre in Kolkata? IRM Infertility Centre is one of the
					leading IVF clinics in Kolkata. Here we treatment by our infertility specialist doctors.',
					'description' => 'Find the best IVF centre in Kolkata? IRM Infertility Centre is one of the
					leading IVF clinics in Kolkata. Here we treatment by our infertility specialist doctors.'
				)
			)
        ])->render();
	}
	public function icsi_fertility_treatment_in_kolkata(){
		$this->view->config([
            'title' => "Best Icsi Fertility Treatment in Kolkata | IRM",
			'metas' => array(
				'name' => array(
					'title' => 'Best Icsi Fertility Treatment in Kolkata | IRM',
					'keywords' => 'IRM is one of the best Icsi Fertility Treatment centre in Kolkata. We
					provide the best treatment and services to patients in the field of ART procedures.',
					'description' => 'IRM is one of the best Icsi Fertility Treatment centre in Kolkata. We
					provide the best treatment and services to patients in the field of ART procedures.'
				)
			)
        ])->render();
	}
}