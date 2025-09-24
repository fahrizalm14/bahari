<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Tbl_pegawai_tpi extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //is_login();
        $this->load->model('Tbl_pegawai_tpi_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $q = urldecode($this->input->get('q', TRUE));
        $start = intval($this->uri->segment(3));

        if ($q <> '') {
            $config['base_url'] = base_url() . '.php/c_url/index.html?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'index.php/tbl_pegawai_tpi/index.html?q=' . urlencode($q);
        } else {
            $config['base_url'] = base_url() . 'index.php/tbl_pegawai_tpi/index/';
            $config['first_url'] = base_url() . 'index.php/tbl_pegawai_tpi/index/';
        }

        $config['per_page'] = 10;
        $config['page_query_string'] = FALSE;
        $config['total_rows'] = $this->Tbl_pegawai_tpi_model->total_rows($q);
        $tbl_pegawai_tpi = $this->Tbl_pegawai_tpi_model->get_limit_data($config['per_page'], $start, $q);
        $config['full_tag_open'] = '<ul class="pagination pagination-sm no-margin pull-right">';
        $config['full_tag_close'] = '</ul>';
        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $data = array(
            'tbl_pegawai_tpi_data' => $tbl_pegawai_tpi,
            'q' => $q,
            'pagination' => $this->pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
        $this->template->load('template', 'tbl_pegawai_tpi/tbl_pegawai_tpi_list', $data);
    }

    public function read($id)
    {
        $row = $this->Tbl_pegawai_tpi_model->get_by_id($id);
        if ($row) {
            $data = array(
                'id' => $row->id,
                'nama' => $row->nama,
                'nik' => $row->nik,
                'jabatan' => $row->jabatan,
                'tpi' => $row->tpi,
            );
            $this->template->load('template', 'tbl_pegawai_tpi/tbl_pegawai_tpi_read', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('tbl_pegawai_tpi'));
        }
    }

    public function create()
    {
        $data = array(
            'button' => 'Create',
            'action' => site_url('tbl_pegawai_tpi/create_action'),
            'id' => set_value('id'),
            'nama' => set_value('nama'),
            'nik' => set_value('nik'),
            'jabatan' => set_value('jabatan'),
            'tpi' => set_value('tpi'),
            'opsi_tpi' => $this->Tbl_pegawai_tpi_model->get_all_tpi(),
        );
        $this->template->load('template', 'tbl_pegawai_tpi/tbl_pegawai_tpi_form', $data);
    }

    public function create_action()
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
                'nama' => $this->input->post('nama', TRUE),
                'nik' => $this->input->post('nik', TRUE),
                'jabatan' => $this->input->post('jabatan', TRUE),
                'tpi' => $this->input->post('tpi', TRUE),
            );

            $this->Tbl_pegawai_tpi_model->insert($data);
            $this->session->set_flashdata('message', 'Create Record Success 2');
            redirect(site_url('tbl_pegawai_tpi'));
        }
    }

    public function update($id)
    {
        $row = $this->Tbl_pegawai_tpi_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('tbl_pegawai_tpi/update_action'),
                'id' => set_value('id', $row->id),
                'nama' => set_value('nama', $row->nama),
                'nik' => set_value('nik', $row->nik),
                'jabatan' => set_value('jabatan', $row->jabatan),
                'tpi' => set_value('tpi', $row->tpi),
                'opsi_tpi' => $this->Tbl_pegawai_tpi_model->get_all_tpi(),
            );
            $this->template->load('template', 'tbl_pegawai_tpi/tbl_pegawai_tpi_form', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('tbl_pegawai_tpi'));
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
                'nik' => $this->input->post('nik', TRUE),
                'jabatan' => $this->input->post('jabatan', TRUE),
                'tpi' => $this->input->post('tpi', TRUE),
            );

            $this->Tbl_pegawai_tpi_model->update($this->input->post('id', TRUE), $data);
            $this->session->set_flashdata('message', 'Update Record Success');
            redirect(site_url('tbl_pegawai_tpi'));
        }
    }

    public function delete($id)
    {
        $row = $this->Tbl_pegawai_tpi_model->get_by_id($id);

        if ($row) {
            $this->Tbl_pegawai_tpi_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('tbl_pegawai_tpi'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('tbl_pegawai_tpi'));
        }
    }

    public function _rules()
    {
        $this->form_validation->set_rules('nama', 'nama', 'trim|required');
        $this->form_validation->set_rules('nik', 'nik', 'trim|required');
        $this->form_validation->set_rules('jabatan', 'jabatan', 'trim|required');
        $this->form_validation->set_rules('tpi', 'tpi', 'trim|required');

        $this->form_validation->set_rules('id', 'id', 'trim');
        $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

    public function excel()
    {
        $this->load->helper('exportexcel');
        $namaFile = "tbl_pegawai_tpi.xls";
        $judul = "tbl_pegawai_tpi";
        $tablehead = 0;
        $tablebody = 1;
        $nourut = 1;
        //penulisan header
        header("Pragma: public");
        header("Expires: 0");
        header("Cache-Control: must-revalidate, post-check=0,pre-check=0");
        header("Content-Type: application/force-download");
        header("Content-Type: application/octet-stream");
        header("Content-Type: application/download");
        header("Content-Disposition: attachment;filename=" . $namaFile . "");
        header("Content-Transfer-Encoding: binary ");

        xlsBOF();

        $kolomhead = 0;
        xlsWriteLabel($tablehead, $kolomhead++, "No");
        xlsWriteLabel($tablehead, $kolomhead++, "Nama");
        xlsWriteLabel($tablehead, $kolomhead++, "Nik");
        xlsWriteLabel($tablehead, $kolomhead++, "Jabatan");
        xlsWriteLabel($tablehead, $kolomhead++, "Tpi");

        foreach ($this->Tbl_pegawai_tpi_model->get_all() as $data) {
            $kolombody = 0;

            //ubah xlsWriteLabel menjadi xlsWriteNumber untuk kolom numeric
            xlsWriteNumber($tablebody, $kolombody++, $nourut);
            xlsWriteLabel($tablebody, $kolombody++, $data->nama);
            xlsWriteLabel($tablebody, $kolombody++, $data->nik);
            xlsWriteLabel($tablebody, $kolombody++, $data->jabatan);
            xlsWriteLabel($tablebody, $kolombody++, $data->tpi);

            $tablebody++;
            $nourut++;
        }

        xlsEOF();
        exit();
    }
}

/* End of file Tbl_pegawai_tpi.php */
/* Location: ./application/controllers/Tbl_pegawai_tpi.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2025-09-24 19:01:40 */
/* http://harviacode.com */