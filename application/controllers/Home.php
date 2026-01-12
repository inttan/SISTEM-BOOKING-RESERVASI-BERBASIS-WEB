<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Load the licensing library
        $this->load->library('licensing');
        // Perform license check
        $this->licensing->check_license();
        // Load the session library if not autoloaded
        $this->load->library('session');
        // Load the model if not autoloaded
        $this->load->model('m_model'); // Assuming your model is named m_model
    }

    public function index()
    {
        // Check if user is already logged in
        if ($this->session->userdata('level') == 'Administrator' || $this->session->userdata('level') == 'User') {
            // Redirect logged-in users to the dashboard
            redirect('admin/dashboard');
        } else {
            // User is not logged in, show login page
            $data['title']  = 'Login';

            // Generate captcha
            $digit1 = mt_rand(1, 20);
            $digit2 = mt_rand(1, 20);
            
            // Store captcha answer in session
            $captcha = array('captcha' => $digit1 + $digit2);
            $this->session->set_userdata($captcha);
            
            // Prepare captcha display for the view
            $data['captcha'] = "$digit1 + $digit2 = ?";

            // Get application data (assuming get_desc fetches a single row or similar)
            $data['aplikasi'] = $this->m_model->get_desc('tb_aplikasi');

            // Load the login view
            $this->load->view('login', $data);
        }
    }
    
    public function auth()
    {
        // It's better to set timezone globally in config/config.php
        // date_default_timezone_set('Asia/Jakarta'); 

        $username   = $this->input->post('username'); // Use CodeIgniter's input class
        $password   = $this->input->post('password');
        $jawaban    = $this->input->post('jawaban');

        // Validate captcha input
        if (!empty($jawaban)) {
            if ($jawaban == $this->session->userdata('captcha')) {
                $where = array('username' => $username);
                $cek = $this->m_model->get_where($where, 'tb_user');

                if ($cek->num_rows() > 0) {
                    $row = $cek->row_array(); // Get single row as array directly

                    if (password_verify($password, $row['password'])) {
                        if ($row['login'] == 'Ya') {
                            $datauser = array(
                                'id'            => $row['id'],
                                'nama'          => $row['nama'], 
                                'jenisKelamin'  => $row['jenisKelamin'], 
                                'telp'          => $row['telp'],  
                                'email'         => $row['email'],
                                'login'         => $row['login'],
                                'alamat'        => $row['alamat'],
                                'username'      => $row['username'],
                                'skin'          => $row['skin'],
                                'level'         => $row['level'],
                                'foto'          => $row['foto'],
                                'terdaftar'     => $row['terdaftar'],
                                'start_time'    => date('Y-m-d H:i:s'), // Current login time
                            );
                            $this->session->set_userdata($datauser);

                            $insertLog = array(
                                'idUser'    => $row['id'],
                                'status'    => 'Login',
                                'ipAddress' => $this->input->ip_address(), // More robust IP
                                'device'    => $this->input->user_agent(), // More robust User Agent
                                'terdaftar' => date('Y-m-d H:i:s'), // Log timestamp
                            );
                            $this->m_model->insert($insertLog, 'tb_log');

                            // Redirect based on user level (both currently go to admin/dashboard)
                            if ($row['level'] == 'Administrator' || $row['level'] == 'User') {
                                redirect('admin/dashboard');
                            }
                        } else {
                            $this->session->set_flashdata('pesan', 'Tidak ada akses login, silahkan hubungi administrator!');
                            redirect('home');
                        }
                    } else {
                        $this->session->set_flashdata('pesan', 'Password anda salah!');
                        redirect('home');
                    }
                } else {
                    $this->session->set_flashdata('pesan', 'Username tidak ditemukan!');
                    redirect('home');
                }
            } else {
                $this->session->set_flashdata('pesan', 'Hitung dengan benar!');
                redirect('home');
            }
        } else {
            $this->session->set_flashdata('pesan', 'Captcha harap diisi!');
            redirect('home');
        }
    }

    public function logout()
    {
        // It's better to set timezone globally in config/config.php
        // date_default_timezone_set('Asia/Jakarta');

        $insertLog = array(
            'idUser'    => $this->session->userdata('id'),
            'status'    => 'Logout',
            'ipAddress' => $this->input->ip_address(), // More robust IP
            'device'    => $this->input->user_agent(), // More robust User Agent
            'terdaftar' => date('Y-m-d H:i:s'), // Log timestamp
        );
        $this->m_model->insert($insertLog, 'tb_log');

        $this->session->sess_destroy(); // Destroy all session data
        redirect('home'); // Redirect to login page
    }
}