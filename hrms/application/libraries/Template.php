<?php
class Template
{
    protected $CI;
    protected $template;

    public function __construct()
    {
        $this->CI = &get_instance();
        $this->template = array();
    }

    public function template_render($content, $data = NULL)
    {
        if (!$content) {
            return NULL;
        } else {
            // Ensure data is always an array to prevent warnings
            $view_data = is_array($data) ? $data : array();

            // Debug: Check what data we're passing
            log_message('debug', 'Template data: ' . print_r($view_data, true));

            try {
                $this->template['header'] = $this->CI->load->view('vms/header', $view_data, TRUE);
                $this->template['sidebar'] = $this->CI->load->view('vms/sidebar', $view_data, TRUE);
                $this->template['content'] = $this->CI->load->view($content, $view_data, TRUE);
                $this->template['footer'] = $this->CI->load->view('vms/footer', $view_data, TRUE);
                return $this->CI->load->view('vms/template', $this->template);
            } catch (Exception $e) {
                log_message('error', 'Template rendering error: ' . $e->getMessage());
                show_error('Unable to load the page. Please try again.');
            }
        }
    }
}



// defined('BASEPATH') OR exit('No direct script access allowed');

// class Template {

//     protected $CI;

// 	//To initialize variables, functions and libraries
//     public function __construct()
//     {	
// 		$this->CI =& get_instance();
//     }

//     //To render admin contents
//     public function template_render($content, $data = NULL)
//     {
        
//         if ( ! $content)
//         {
            
//             return NULL;
//         }
//         else
//         {
//             $this->template['header']  = $this->CI->load->view('vms/header', $data, TRUE);
//             $this->template['sidebar']  = $this->CI->load->view('vms/sidebar', $data, TRUE);
//             $this->template['content'] = $this->CI->load->view($content, $data, TRUE);
//             $this->template['footer']  = $this->CI->load->view('vms/footer', $data, TRUE);
            
//             return $this->CI->load->view('vms/template', $this->template);
//         }
// 	}
// }
