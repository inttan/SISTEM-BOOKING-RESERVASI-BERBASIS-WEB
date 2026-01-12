<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Aplikasi extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('licensing');
        $this->load->library('session');
        $this->load->model('m_model');
        $this->licensing->check_license();

        if (!$this->session->userdata('level')) {
            $this->session->set_flashdata('pesan', 'Anda harus masuk terlebih dahulu!');
            redirect('home');
        } elseif ($this->session->userdata('level') !== 'Administrator') {
            redirect('home');
        }
    }

    public function index()
    {
        $data['title']    = 'Tentang Aplikasi';
        $data['subtitle'] = 'Atur aplikasi anda disini';
        $data['collapse'] = 'No';

        // Dapatkan data aplikasi (hanya 1 baris)
        $aplikasi = $this->m_model->get_desc('tb_aplikasi')->row_array();
        $data['aplikasi'] = $aplikasi ?? [];

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar');
        $this->load->view('admin/aplikasi', $data);
        $this->load->view('admin/templates/footer');
    }

    public function update()
    {
        $id     = $this->input->post('id', TRUE);
        $nama   = $this->input->post('nama', TRUE);
        $email  = $this->input->post('email', TRUE);
        $telp   = $this->input->post('telp', TRUE);
        $alamat = $this->input->post('alamat', TRUE);

        $where = ['id' => $id];
        $data_to_update = [
            'nama'   => $nama,
            'email'  => $email,
            'telp'   => $telp,
            'alamat' => $alamat,
        ];

        // Upload logo jika ada
        if (!empty($_FILES['logo']['name'])) {
            $config['upload_path']   = './assets/logo/';
            $config['allowed_types'] = 'png|jpg|jpeg';
            $config['file_name']     = 'Logo-' . time();
            $config['max_size']      = 5120;

            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('logo')) {
                $upload_data = $this->upload->data();
                $data_to_update['logo'] = $upload_data['file_name'];

                // Hapus logo lama
                $old = $this->m_model->get_where($where, 'tb_aplikasi')->row();
                if ($old && !empty($old->logo) && file_exists('./assets/logo/' . $old->logo)) {
                    unlink('./assets/logo/' . $old->logo);
                }
            } else {
                $this->session->set_flashdata('pesan', 'Gagal mengunggah logo: ' . $this->upload->display_errors());
                redirect('admin/aplikasi');
                return;
            }
        }

        // Update data
        $this->m_model->update($where, $data_to_update, 'tb_aplikasi');
        $this->session->set_flashdata('pesan', 'Pengaturan aplikasi berhasil diubah!');
        redirect('admin/aplikasi');
    }

    public function delete_logo($id)
    {
        $where = ['id' => $id];
        $aplikasi = $this->m_model->get_where($where, 'tb_aplikasi')->row();

        $this->m_model->update($where, ['logo' => ''], 'tb_aplikasi');

        if ($aplikasi && !empty($aplikasi->logo) && file_exists('./assets/logo/' . $aplikasi->logo)) {
            unlink('./assets/logo/' . $aplikasi->logo);
        }

        $this->session->set_flashdata('pesan', 'Logo berhasil dihapus!');
        redirect('admin/aplikasi');
    }
}
