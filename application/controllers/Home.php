<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Home Controller
 * Handles the main IronPDF for C++ landing page.
 * Loads content from a JSON data source and passes it to the view.
 */
class Home extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
    }

    /**
     * Index method — main landing page
     */
    public function index()
    {
        // Load content from JSON data source
        $json_path = FCPATH . 'data/content.json';

        if (file_exists($json_path)) {
            $json_content = file_get_contents($json_path);
            $data = json_decode($json_content, true);
        } else {
            // Fallback empty data
            $data = [];
            log_message('error', 'content.json not found at: ' . $json_path);
        }

        // Pass data to view
        $this->load->view('home', $data);
    }

    /**
     * Handle email signup form submission (AJAX)
     */
    public function signup()
    {
        if ($this->input->is_ajax_request()) {
            $email = $this->input->post('email', TRUE);

            // Basic validation
            $this->load->library('form_validation');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');

            if ($this->form_validation->run() === FALSE) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Please enter a valid email address.'
                ]);
            } else {
                // In production: save to DB, send confirmation email, etc.
                echo json_encode([
                    'success' => true,
                    'message' => 'Thank you! You\'ve been added to the early access list.'
                ]);
            }
        } else {
            redirect('/');
        }
    }
}
