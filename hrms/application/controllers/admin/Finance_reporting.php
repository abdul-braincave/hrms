<?php
defined('BASEPATH') or exit('No direct script access allowed');
require_once(APPPATH . 'third_party/dompdf/autoload.inc.php');

use Dompdf\Dompdf;
use Dompdf\Options;

class Finance_reporting extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model("Xin_model");
        $this->load->model("Finance_model");
        $this->load->library('session');
    }

    public function index()
    {

        $session = $this->session->userdata('username');
        if (empty($session)) {
            redirect('admin/');
        }

        $data['title'] = 'Finance Reports | ' . $this->Xin_model->site_title();
        $data['breadcrumbs'] = 'Finance Reports';
        $data['path_url'] = 'finance_reports';

        $data['subview'] = $this->load->view("admin/reports/finance_reports", $data, TRUE);
        // $this->load->view('admin/layout/layout_main', $data);
        $this->load->view('admin/layout/pms/layout_pms', $data);
    }

    // public function bank_report()
    // {
    //     $data['title'] = 'Bank Report';
    //     $data['breadcrumbs'] = 'Bank Report';
    //     $data['path_url'] = 'bank_report';

    //     $data['subview'] = $this->load->view("admin/reports/bank_report", $data, TRUE);
    //     $this->load->view('admin/layout/layout_main', $data);
    // }

    public function bank_report()
	{
		$html = $this->load->view('admin/reports/bank_report', [], true);

		$options = new \Dompdf\Options();
		$options->set('isHtml5ParserEnabled', true);
		$options->set('isRemoteEnabled', true);

		$dompdf = new \Dompdf\Dompdf($options);
		
		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'portrait');
		$dompdf->render();

		$dompdf->stream(
			"bank_report.pdf",
			["Attachment" => false]
		);
	}

    public function esi_report()
	{
		$html = $this->load->view('admin/reports/esi_report', [], true);

		$options = new \Dompdf\Options();
		$options->set('isHtml5ParserEnabled', true);
		$options->set('isRemoteEnabled', true);

		$dompdf = new \Dompdf\Dompdf($options);

		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'portrait');
		$dompdf->render();

		$dompdf->stream(
			"esi_report.pdf",
			["Attachment" => false]
		);
	}

    public function pf_report()
	{
		$html = $this->load->view('admin/reports/pf_report', [], true);

		$options = new \Dompdf\Options();
		$options->set('isHtml5ParserEnabled', true);
		$options->set('isRemoteEnabled', true);

		$dompdf = new \Dompdf\Dompdf($options);

		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'Landscape');
		$dompdf->render();

		$dompdf->stream(
			"pf_report.pdf",
			["Attachment" => false]
		);
	}

    public function pt_report()
	{
		$html = $this->load->view('admin/reports/pt_report', [], true);

		$options = new \Dompdf\Options();
		$options->set('isHtml5ParserEnabled', true);
		$options->set('isRemoteEnabled', true);

		$dompdf = new \Dompdf\Dompdf($options);

		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'portrait');
		$dompdf->render();

		$dompdf->stream(
			"pt_report.pdf",
			["Attachment" => false]
		);
	}

    public function tds_report()
	{
		// Load view as HTML
		$html = $this->load->view('admin/reports/tds_report', [], true);

		// Dompdf options
		$options = new \Dompdf\Options();
		$options->set('isHtml5ParserEnabled', true);
		$options->set('isRemoteEnabled', true);

		// Create Dompdf instance
		$dompdf = new \Dompdf\Dompdf($options);

		// Load HTML
		$dompdf->loadHtml($html);

		// Paper settings
		$dompdf->setPaper('A4', 'portrait');

		// Render PDF
		$dompdf->render();

		// Open in browser
		$dompdf->stream(
			"tds_report.pdf",
			["Attachment" => false]
		);
	}

    public function balance_sheet()
{
	$html = $this->load->view('admin/finance_reporting/balance_sheet', [], true);

	$options = new \Dompdf\Options();
	$options->set('isHtml5ParserEnabled', true);
	$options->set('isRemoteEnabled', true);

	$dompdf = new \Dompdf\Dompdf($options);

	$dompdf->loadHtml($html);
	$dompdf->setPaper('A4', 'portrait');
	$dompdf->render();

	$dompdf->stream("balance_sheet.pdf", ["Attachment" => false]);
}

public function profit_loss()
{
	$html = $this->load->view('admin/finance_reporting/profit_loss', [], true);

	$options = new \Dompdf\Options();
	$options->set('isHtml5ParserEnabled', true);
	$options->set('isRemoteEnabled', true);

	$dompdf = new \Dompdf\Dompdf($options);

	$dompdf->loadHtml($html);
	$dompdf->setPaper('A4', 'portrait');
	$dompdf->render();

	$dompdf->stream("profit_loss.pdf", ["Attachment" => false]);
}

public function cash_flow_statement()
{
	$html = $this->load->view('admin/finance_reporting/cash_flow_statement', [], true);

	$options = new \Dompdf\Options();
	$options->set('isHtml5ParserEnabled', true);
	$options->set('isRemoteEnabled', true);

	$dompdf = new \Dompdf\Dompdf($options);

	$dompdf->loadHtml($html);
	$dompdf->setPaper('A4', 'portrait');
	$dompdf->render();

	$dompdf->stream("cash_flow_statement.pdf", ["Attachment" => false]);
}

public function fiscal_report()
{
	$html = $this->load->view('admin/finance_reporting/fiscal_report', [], true);

	$options = new \Dompdf\Options();
	$options->set('isHtml5ParserEnabled', true);
	$options->set('isRemoteEnabled', true);

	$dompdf = new \Dompdf\Dompdf($options);

	$dompdf->loadHtml($html);
	$dompdf->setPaper('A4', 'portrait');
	$dompdf->render();

	$dompdf->stream("fiscal_report.pdf", ["Attachment" => false]);
}

public function budget_report()
{
	$html = $this->load->view('admin/finance_reporting/budget_report', [], true);

	$options = new \Dompdf\Options();
	$options->set('isHtml5ParserEnabled', true);
	$options->set('isRemoteEnabled', true);

	$dompdf = new \Dompdf\Dompdf($options);

	$dompdf->loadHtml($html);
	$dompdf->setPaper('A4', 'portrait');
	$dompdf->render();

	$dompdf->stream("budget_report.pdf", ["Attachment" => false]);
}

public function tax_report()
{
	$html = $this->load->view('admin/finance_reporting/tax_report', [], true);

	$options = new \Dompdf\Options();
	$options->set('isHtml5ParserEnabled', true);
	$options->set('isRemoteEnabled', true);

	$dompdf = new \Dompdf\Dompdf($options);

	$dompdf->loadHtml($html);
	$dompdf->setPaper('A4', 'portrait');
	$dompdf->render();

	$dompdf->stream("tax_report.pdf", ["Attachment" => false]);
}

    public function expense_report()
    {
        $data['title'] = 'Expense Report';
        $data['breadcrumbs'] = 'Expense Report';
        $data['path_url'] = 'expense_report';

        $data['subview'] = $this->load->view("admin/reports/expense_report", $data, TRUE);
        // $this->load->view('admin/layout/layout_main', $data);
    }

    public function income_report()
    {
        $data['title'] = 'Income Report';
        $data['breadcrumbs'] = 'Income Report';
        $data['path_url'] = 'income_report';

        $data['subview'] = $this->load->view("admin/reports/income_report", $data, TRUE);
        // $this->load->view('admin/layout/layout_main', $data);
    }

    public function transfer_report()
    {
        $data['title'] = 'Transfer Report';
        $data['breadcrumbs'] = 'Transfer Report';
        $data['path_url'] = 'transfer_report';

        $data['subview'] = $this->load->view("admin/reports/transfer_report", $data, TRUE);
        // $this->load->view('admin/layout/layout_main', $data);
    }
}
