<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Tbl_pembudidaya extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //is_login();
        $this->load->model('Tbl_pembudidaya_model');
        $this->load->model('Tbl_kecamatan_model');
        $this->load->model('Tbl_kategori_ikan_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $q = urldecode($this->input->get('q', TRUE));
        $start = intval($this->uri->segment(3));

        if ($q <> '') {
            $config['base_url'] = base_url() . '.php/c_url/index.html?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'index.php/tbl_pembudidaya/index.html?q=' . urlencode($q);
        } else {
            $config['base_url'] = base_url() . 'index.php/tbl_pembudidaya/index/';
            $config['first_url'] = base_url() . 'index.php/tbl_pembudidaya/index/';
        }

        $config['per_page'] = 10;
        $config['page_query_string'] = FALSE;
        $config['total_rows'] = $this->Tbl_pembudidaya_model->total_rows($q);
        $tbl_pembudidaya = $this->Tbl_pembudidaya_model->get_limit_data($config['per_page'], $start, $q);
        $config['full_tag_open'] = '<ul class="pagination pagination-sm no-margin pull-right">';
        $config['full_tag_close'] = '</ul>';
        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $data = array(
            'tbl_pembudidaya_data' => $tbl_pembudidaya,
            'q' => $q,
            'pagination' => $this->pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
            'user_level' => $this->session->userdata('id_user_level')
        );

        $this->template->load('template', 'tbl_pembudidaya/tbl_pembudidaya_list', $data);
    }

    public function read($id)
    {
        $row = $this->Tbl_pembudidaya_model->get_by_id($id);
        if ($row) {
            $data = array(
                'id' => $row->id,
                'nama' => $row->nama,
                'kecamatan' => $row->kecamatan,
                'kategori' => $row->kategori,
                'no_hp' => $row->no_hp,
            );
            $this->template->load('template', 'tbl_pembudidaya/tbl_pembudidaya_read', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('tbl_pembudidaya'));
        }
    }

    public function create()
    {
        $data = array(
            'button' => 'Create',
            'action' => site_url('tbl_pembudidaya/create_action'),
            'id' => set_value('id'),
            'nama' => set_value('nama'),
            'kecamatan' => set_value('kecamatan'),
            'kategori' => set_value('kategori'),
            'no_hp' => set_value('no_hp'),
            // 'opsi_kecamatan' => $this->Tbl_kecamatan_model->get_all(),
            'opsi_kategori' => $this->Tbl_kategori_ikan_model->get_all(),
        );

        // var_dump($data['opsi_kecamatan']);
        // die;
        $this->template->load('template', 'tbl_pembudidaya/tbl_pembudidaya_form', $data);
    }

    public function create_action()
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
                'nama' => $this->input->post('nama', TRUE),
                'kecamatan' => $this->input->post('kecamatan', TRUE),
                'kategori' => $this->input->post('kategori', TRUE),
                'no_hp' => $this->input->post('no_hp', TRUE),
            );

            $this->Tbl_pembudidaya_model->insert($data);
            $this->session->set_flashdata('message', 'Create Record Success 2');
            redirect(site_url('tbl_pembudidaya'));
        }
    }

    public function update($id)
    {
        $row = $this->Tbl_pembudidaya_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('tbl_pembudidaya/update_action'),
                'id' => set_value('id', $row->id),
                'nama' => set_value('nama', $row->nama),
                'kecamatan' => set_value('kecamatan', $row->kecamatan),
                'kategori' => set_value('kategori', $row->kategori),
                'no_hp' => set_value('no_hp', $row->no_hp),
                'opsi_kecamatan' => $this->Tbl_kecamatan_model->get_all(),
                'opsi_kategori' => $this->Tbl_kategori_ikan_model->get_all(),
            );
            $this->template->load('template', 'tbl_pembudidaya/tbl_pembudidaya_form', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('tbl_pembudidaya'));
        }
    }

    public function update_action()
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('id', TRUE));
        } else {
            $data = array(
                'nama' => $this->input->post('nama', TRUE),
                'kecamatan' => $this->input->post('kecamatan', TRUE),
                'kategori' => $this->input->post('kategori', TRUE),
                'no_hp' => $this->input->post('no_hp', TRUE),
            );

            $this->Tbl_pembudidaya_model->update($this->input->post('id', TRUE), $data);
            $this->session->set_flashdata('message', 'Update Record Success');
            redirect(site_url('tbl_pembudidaya'));
        }
    }

    public function delete($id)
    {
        $row = $this->Tbl_pembudidaya_model->get_by_id($id);

        if ($row) {
            $this->Tbl_pembudidaya_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('tbl_pembudidaya'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('tbl_pembudidaya'));
        }
    }

    public function _rules()
    {
        $this->form_validation->set_rules('nama', 'nama', 'trim|required');
        $this->form_validation->set_rules('kecamatan', 'alamat', 'trim|required');
        $this->form_validation->set_rules('kategori', 'kategori', 'trim|required');

        $this->form_validation->set_rules('id', 'id', 'trim');
        $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }
}

/* End of file Tbl_pembudidaya.php */
/* Location: ./application/controllers/Tbl_pembudidaya.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2025-08-12 08:14:55 */
/* http://harviacode.com */