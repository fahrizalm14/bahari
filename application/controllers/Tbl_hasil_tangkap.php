<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Tbl_hasil_tangkap extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        //is_login();
        $this->load->model('Tbl_hasil_tangkap_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $q = urldecode($this->input->get('q', TRUE));
        $start = intval($this->uri->segment(3));

        if ($q <> '') {
            $config['base_url'] = base_url() . '.php/c_url/index.html?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'index.php/tbl_hasil_tangkap/index.html?q=' . urlencode($q);
        } else {
            $config['base_url'] = base_url() . 'index.php/tbl_hasil_tangkap/index/';
            $config['first_url'] = base_url() . 'index.php/tbl_hasil_tangkap/index/';
        }

        $config['per_page'] = 10;
        $config['page_query_string'] = FALSE;
        $config['total_rows'] = $this->Tbl_hasil_tangkap_model->total_rows($q);
        $tbl_hasil_tangkap = $this->Tbl_hasil_tangkap_model->get_limit_data($config['per_page'], $start, $q);
        $config['full_tag_open'] = '<ul class="pagination pagination-sm no-margin pull-right">';
        $config['full_tag_close'] = '</ul>';
        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $data = array(
            'tbl_hasil_tangkap_data' => $tbl_hasil_tangkap,
            'q' => $q,
            'pagination' => $this->pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
        $this->template->load('template', 'tbl_hasil_tangkap/tbl_hasil_tangkap_list', $data);
    }

    public function read($id)
    {
        $row = $this->Tbl_hasil_tangkap_model->get_by_id($id);
        if ($row) {
            $data = array(
                'id' => $row->id,
                'tpi' => $row->tpi,
                'bulan' => $row->bulan,
                'hasil' => $row->hasil,
            );
            $this->template->load('template', 'tbl_hasil_tangkap/tbl_hasil_tangkap_read', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('tbl_hasil_tangkap'));
        }
    }

    public function create()
    {
        $data = array(
            'button' => 'Create',
            'action' => site_url('tbl_hasil_tangkap/create_action'),
            'id' => set_value('id'),
            'tpi' => set_value('tpi'),
            'bulan' => set_value('bulan'),
            'hasil' => set_value('hasil'),
            'opsi_tpi' => $this->Tbl_hasil_tangkap_model->get_all_tpi(),
        );
        $this->template->load('template', 'tbl_hasil_tangkap/tbl_hasil_tangkap_form', $data);
    }

    public function create_action()
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->create();
        } else {
            $data = array(
                'tpi' => $this->input->post('tpi', TRUE),
                'bulan' => $this->input->post('bulan', TRUE),
                'hasil' => $this->input->post('hasil', TRUE),
            );

            $this->Tbl_hasil_tangkap_model->insert($data);
            $this->session->set_flashdata('message', 'Create Record Success 2');
            redirect(site_url('tbl_hasil_tangkap'));
        }
    }

    public function update($id)
    {
        $row = $this->Tbl_hasil_tangkap_model->get_by_id($id);

        if ($row) {
            $data = array(
                'button' => 'Update',
                'action' => site_url('tbl_hasil_tangkap/update_action'),
                'id' => set_value('id', $row->id),
                'tpi' => set_value('tpi', $row->tpi),
                'bulan' => set_value('bulan', $row->bulan),
                'hasil' => set_value('hasil', $row->hasil),
                'opsi_tpi' => $this->Tbl_hasil_tangkap_model->get_all_tpi(),
            );
            $this->template->load('template', 'tbl_hasil_tangkap/tbl_hasil_tangkap_form', $data);
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('tbl_hasil_tangkap'));
        }
    }

    public function update_action()
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->update($this->input->post('id', TRUE));
        } else {
            $data = array(
                'tpi' => $this->input->post('tpi', TRUE),
                'bulan' => $this->input->post('bulan', TRUE),
                'hasil' => $this->input->post('hasil', TRUE),
            );

            $this->Tbl_hasil_tangkap_model->update($this->input->post('id', TRUE), $data);
            $this->session->set_flashdata('message', 'Update Record Success');
            redirect(site_url('tbl_hasil_tangkap'));
        }
    }

    public function delete($id)
    {
        $row = $this->Tbl_hasil_tangkap_model->get_by_id($id);

        if ($row) {
            $this->Tbl_hasil_tangkap_model->delete($id);
            $this->session->set_flashdata('message', 'Delete Record Success');
            redirect(site_url('tbl_hasil_tangkap'));
        } else {
            $this->session->set_flashdata('message', 'Record Not Found');
            redirect(site_url('tbl_hasil_tangkap'));
        }
    }

    public function _rules()
    {
        $this->form_validation->set_rules('tpi', 'tpi', 'trim|required');
        $this->form_validation->set_rules('bulan', 'bulan', 'trim|required');
        $this->form_validation->set_rules('hasil', 'hasil', 'trim|required');

        $this->form_validation->set_rules('id', 'id', 'trim');
        $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }

    public function excel()
    {
        $this->load->helper('exportexcel');
        $namaFile = "tbl_hasil_tangkap.xls";
        $judul = "tbl_hasil_tangkap";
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
        xlsWriteLabel($tablehead, $kolomhead++, "Tpi");
        xlsWriteLabel($tablehead, $kolomhead++, "Bulan");
        xlsWriteLabel($tablehead, $kolomhead++, "Hasil");

        foreach ($this->Tbl_hasil_tangkap_model->get_all() as $data) {
            $kolombody = 0;

            //ubah xlsWriteLabel menjadi xlsWriteNumber untuk kolom numeric
            xlsWriteNumber($tablebody, $kolombody++, $nourut);
            xlsWriteLabel($tablebody, $kolombody++, $data->tpi);
            xlsWriteLabel($tablebody, $kolombody++, $data->bulan);
            xlsWriteLabel($tablebody, $kolombody++, $data->hasil);

            $tablebody++;
            $nourut++;
        }

        xlsEOF();
        exit();
    }
}

/* End of file Tbl_hasil_tangkap.php */
/* Location: ./application/controllers/Tbl_hasil_tangkap.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2025-09-24 19:14:21 */
/* http://harviacode.com */