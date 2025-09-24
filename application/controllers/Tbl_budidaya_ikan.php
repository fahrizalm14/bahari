<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Tbl_budidaya_ikan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //is_login();
        $this->load->model('Tbl_budidaya_ikan_model');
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
            $config['first_url'] = base_url() . 'index.php/tbl_budidaya_ikan/index.html?q=' . urlencode($q);
        } else {
            $config['base_url'] = base_url() . 'index.php/tbl_budidaya_ikan/index/';
            $config['first_url'] = base_url() . 'index.php/tbl_budidaya_ikan/index/';
        }

        $config['per_page'] = 10;
        $config['page_query_string'] = FALSE;
        $config['total_rows'] = $this->Tbl_budidaya_ikan_model->total_rows($q);
        $tbl_budidaya_ikan = $this->Tbl_budidaya_ikan_model->get_limit_data($config['per_page'], $start, $q);
        $config['full_tag_open'] = '<ul class="pagination pagination-sm no-margin pull-right">';
        $config['full_tag_close'] = '</ul>';
        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $data = array(
            'tbl_budidaya_ikan_data' => $tbl_budidaya_ikan,
            'q' => $q,
            'pagination' => $this->pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
            'user_level' => $this->session->userdata('id_user_level'),
        );
        $this->template->load('template', 'tbl_budidaya_ikan/tbl_budidaya_ikan_list', $data);
    }

    public function read($id)
    {
        $row = $this->Tbl_budidaya_ikan_model->get_by_id($id);
        if ($row) {
            $data = array(
                'id' => $row->id,
                'kecamatan' => $row->kecamatan,
                'kategori' => $row->kategori,
                'jml_pembudidaya' => $row->jml_pembudidaya,
                'jml_nominal' => $row->jml_nominal,
                'jml_berat' => $row->jml_berat,
                'bulan' => $row->bulan,
            );
            $this->template->load('template', 'tbl_budidaya_ikan/tbl_budidaya_ikan_read', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('tbl_budidaya_ikan'));
        }
    }

    public function create()
    {
        $data = array(
            'button' => 'Create',
            'action' => site_url('tbl_budidaya_ikan/create_action'),
            'id' => set_value('id'),
            'kecamatan' => set_value('kecamatan'),
            'kategori' => set_value('kategori'),
            'jml_pembudidaya' => set_value('jml_pembudidaya'),
            'jml_nominal' => set_value('jml_nominal'),
            'bulan' => set_value('bulan'),
            'jml_berat' => set_value('jml_berat'),
            'opsi_kecamatan' => $this->Tbl_kecamatan_model->get_all(),
            'opsi_kategori' => $this->Tbl_kategori_ikan_model->get_all(),
        );
        $this->template->load('template', 'tbl_budidaya_ikan/tbl_budidaya_ikan_form', $data);
    }

    public function create_action()
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
                'kecamatan' => $this->input->post('kecamatan', TRUE),
                'kategori' => $this->input->post('kategori', TRUE),
                'jml_pembudidaya' => $this->input->post('jml_pembudidaya', TRUE),
                'jml_nominal' => $this->input->post('jml_nominal', TRUE),
                'bulan' => $this->input->post('bulan', TRUE),
                'jml_berat' => $this->input->post('jml_berat', TRUE),
            );

            $this->Tbl_budidaya_ikan_model->insert($data);
            $this->session->set_flashdata('message', 'Create Record Success 2');
            redirect(site_url('tbl_budidaya_ikan'));
        }
    }

    public function update($id)
    {
        $row = $this->Tbl_budidaya_ikan_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('tbl_budidaya_ikan/update_action'),
                'id' => set_value('id', $row->id),
                'kecamatan' => set_value('kecamatan', $row->kecamatan),
                'kategori' => set_value('kategori', $row->kategori),
                'jml_pembudidaya' => set_value('jml_pembudidaya', $row->jml_pembudidaya),
                'jml_nominal' => set_value('jml_nominal', $row->jml_nominal),
                'bulan' => set_value('bulan', $row->bulan),
                'jml_berat' => set_value('jml_berat', $row->jml_berat),
                'opsi_kecamatan' => $this->Tbl_kecamatan_model->get_all(),
                'opsi_kategori' => $this->Tbl_kategori_ikan_model->get_all(),
            );
            $this->template->load('template', 'tbl_budidaya_ikan/tbl_budidaya_ikan_form', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('tbl_budidaya_ikan'));
        }
    }

    public function update_action()
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('id', TRUE));
        } else {
            $data = array(
                'kecamatan' => $this->input->post('kecamatan', TRUE),
                'kategori' => $this->input->post('kategori', TRUE),
                'jml_pembudidaya' => $this->input->post('jml_pembudidaya', TRUE),
                'jml_nominal' => $this->input->post('jml_nominal', TRUE),
                'jml_berat' => $this->input->post('jml_berat', TRUE),
                'bulan' => $this->input->post('bulan', TRUE),
            );

            $this->Tbl_budidaya_ikan_model->update($this->input->post('id', TRUE), $data);
            $this->session->set_flashdata('message', 'Update Record Success');
            redirect(site_url('tbl_budidaya_ikan'));
        }
    }

    public function delete($id)
    {
        $row = $this->Tbl_budidaya_ikan_model->get_by_id($id);

        if ($row) {
            $this->Tbl_budidaya_ikan_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('tbl_budidaya_ikan'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('tbl_budidaya_ikan'));
        }
    }

    public function _rules()
    {
        $this->form_validation->set_rules('kecamatan', 'kecamatan', 'trim|required');
        $this->form_validation->set_rules('kategori', 'kategori', 'trim|required');
        $this->form_validation->set_rules('jml_pembudidaya', 'jml pembudidaya', 'trim|required');
        $this->form_validation->set_rules('jml_nominal', 'jml nominal', 'trim|required');
        $this->form_validation->set_rules('jml_berat', 'jml berat', 'trim|required');

        $this->form_validation->set_rules('id', 'id', 'trim');
        $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

    public function excel()
    {
        $this->load->helper('exportexcel');
        $namaFile = "tbl_budidaya_ikan.xls";
        $judul = "tbl_budidaya_ikan";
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
        xlsWriteLabel($tablehead, $kolomhead++, "Bulan");
        xlsWriteLabel($tablehead, $kolomhead++, "Kategori");
        xlsWriteLabel($tablehead, $kolomhead++, "Jml Pembudidaya");
        xlsWriteLabel($tablehead, $kolomhead++, "Jml Nominal");
        xlsWriteLabel($tablehead, $kolomhead++, "Jml Berat");

        foreach ($this->Tbl_budidaya_ikan_model->get_all() as $data) {
            $kolombody = 0;

            //ubah xlsWriteLabel menjadi xlsWriteNumber untuk kolom numeric
            xlsWriteNumber($tablebody, $kolombody++, $nourut);
            xlsWriteLabel($tablebody, $kolombody++, $data->bulan);
            xlsWriteLabel($tablebody, $kolombody++, $data->kategori);
            xlsWriteNumber($tablebody, $kolombody++, $data->jml_pembudidaya);
            xlsWriteNumber($tablebody, $kolombody++, $data->jml_nominal);
            xlsWriteNumber($tablebody, $kolombody++, $data->jml_berat);

            $tablebody++;
            $nourut++;
        }

        xlsEOF();
        exit();
    }
}

/* End of file Tbl_budidaya_ikan.php */
/* Location: ./application/controllers/Tbl_budidaya_ikan.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2025-08-06 06:34:10 */
/* http://harviacode.com */