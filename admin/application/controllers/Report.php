<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// include library phpspreadsheet
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Report extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model("equipment_model");
		$this->load->model("job_model");
		$this->load->model("operator_model");
		$this->load->model("report_model");
	}

	public function index()
	{
		if(isset($_GET['btnReport'])){
			$data = array(
				'resultFindBy' => $this->report_model->findData(),
				'judul' => "Find Data",
				'equipment' => $this->equipment_model->getAll(),
				'job' => $this->job_model->getAll(),
				'operator' => $this->operator_model->getUserOperator()
			);
			$this->load->view('templates/header.php', $data);
			$this->load->view('templates/sidebar.php');
			$this->load->view('report/index.php', $data);
			$this->load->view('templates/footer.php');
		}else{
			$data = array(
				'judul' => "Usage Detail",
				'resultFindBy' => $this->report_model->findAll(),
				'equipment' => $this->equipment_model->getAll(),
				'job' => $this->job_model->getAll(),
				'operator' => $this->operator_model->getUserOperator()
			);
			$this->load->view('templates/header.php', $data);
			$this->load->view('templates/sidebar.php');
			$this->load->view('report/index.php', $data);
			$this->load->view('templates/footer.php');
		}
	}

	public function revTime()
	{
		$post = $this->input->post();
		$data = date('Y-m-d H:i:s', strtotime($post['startDate']));
		$dataend = date('Y-m-d H:i:s', strtotime($post['endDate']));
		$rev_time = $this->report_model;
		$validation = $this->form_validation;
		$validation->set_rules($rev_time->rules());
		if($validation->run()){
			$rev_time->update();
			redirect(base_url().'Report?startDate='.$data.'&endDate='.$dataend);
		}
	}

    public function dlt()
    {
       $_get = $this->input->get();
       $data = @$_get['startDate'];
       $dataend = @$_get['endDate'];
       $id = $_get['id'];
       if(!isset($id)) show_404();
       if($this->report_model->delete($id)){
         redirect(base_url().'Report?startDate='.$data.'&endDate='.$dataend);
     }
    }

	public function export(){
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();

// Buat sebuah variabel untuk menampung pengaturan style dari header tabel
		$style_col = [
      'font' => ['bold' => true], // Set font nya jadi bold
      'alignment' => [
        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, // Set text jadi ditengah secara horizontal (center)
        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER // Set text jadi di tengah secara vertical (middle)
    ],
    'borders' => [
        'top' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border top dengan garis tipis
        'right' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],  // Set border right dengan garis tipis
        'bottom' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border bottom dengan garis tipis
        'left' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN] // Set border left dengan garis tipis
    ]
];

// Buat sebuah variabel untuk menampung pengaturan style dari isi tabel
$style_row = [
	'alignment' => [
        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER // Set text jadi di tengah secara vertical (middle)
    ],
    'borders' => [
        'top' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border top dengan garis tipis
        'right' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],  // Set border right dengan garis tipis
        'bottom' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN], // Set border bottom dengan garis tipis
        'left' => ['borderStyle'  => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN] // Set border left dengan garis tipis
    ]
];

    $sheet->setCellValue('A1', "USAGE REPORT"); // Set kolom A1 dengan tulisan "USAGE REPORT"
    $sheet->mergeCells('A1:J1'); // Set Merge Cell pada kolom A1 sampai I1
    $sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1
    $sheet->getStyle('A1:J1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('A1:J1')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

// Buat header tabel nya pada baris ke 3
    $sheet->setCellValue('A2', "NO"); // Set kolom A3 dengan tulisan "NO"
    $sheet->setCellValue('B2', "DATE"); // Set kolom B3 dengan tulisan "NIS"
    $sheet->setCellValue('C2', "EQUIPMENT"); // Set kolom C3 dengan tulisan "NAMA"
    $sheet->setCellValue('D2', "TYPE A"); // Set kolom D3 dengan tulisan "JENIS KELAMIN"
    $sheet->setCellValue('E2', "JOB DESCRIPTION"); // Set kolom E3 dengan tulisan "ALAMAT"
    $sheet->setCellValue('F2', "WAREHOUSE");
    $sheet->setCellValue('G2', "START");
    $sheet->setCellValue('H2', "END");
    $sheet->setCellValue('I2', "DURATION");
    $sheet->setCellValue('J2', "OPERATOR");

// Apply style header yang telah kita buat tadi ke masing-masing kolom header
    $sheet->getStyle('A2')->applyFromArray($style_col);
    $sheet->getStyle('B2')->applyFromArray($style_col);
    $sheet->getStyle('C2')->applyFromArray($style_col);
    $sheet->getStyle('D2')->applyFromArray($style_col);
    $sheet->getStyle('E2')->applyFromArray($style_col);
    $sheet->getStyle('F2')->applyFromArray($style_col);
    $sheet->getStyle('G2')->applyFromArray($style_col);
    $sheet->getStyle('H2')->applyFromArray($style_col);
    $sheet->getStyle('I2')->applyFromArray($style_col);
    $sheet->getStyle('J2')->applyFromArray($style_col);

    // Panggil function view yang ada di report model untuk menampilkan semua data siswanya
    $_get = $this->input->get();
    $tgl_awal = $_get['startDate'];
    $tgl_akhir = $_get['endDate'];
    $data = $this->report_model->findExport($tgl_awal, $tgl_akhir);
    $no = 1; // Untuk penomoran tabel, di awal set dengan 1
    $numrow = 3; // Set baris pertama untuk isi tabel adalah baris ke 3
        foreach($data as $fetchExport){ // Lakukan looping pada variabel report
        	$sheet->setCellValue('A'.$numrow, $no);
        	$sheet->setCellValue('B'.$numrow, date('d-m-Y', strtotime($fetchExport->tanggal)));
        	$sheet->setCellValue('C'.$numrow, $fetchExport->loader);
        	$sheet->setCellValue('D'.$numrow, $fetchExport->type_a);
        	$sheet->setCellValue('E'.$numrow, $fetchExport->job_description);
        	$sheet->setCellValue('F'.$numrow, $fetchExport->warehouse);
        	$sheet->setCellValue('G'.$numrow, date('H:i:s', strtotime($fetchExport->start_job)));
        	$sheet->setCellValue('H'.$numrow, date('H:i:s', strtotime($fetchExport->stop_job)));
        	$sheet->setCellValue('I'.$numrow, $fetchExport->usage_total);
        	$sheet->setCellValue('J'.$numrow, $fetchExport->nama_operator);

  // Apply style row yang telah kita buat tadi ke masing-masing baris (isi tabel)
        	$sheet->getStyle('A'.$numrow)->applyFromArray($style_row);
        	$sheet->getStyle('B'.$numrow)->applyFromArray($style_row);
        	$sheet->getStyle('C'.$numrow)->applyFromArray($style_row);
        	$sheet->getStyle('D'.$numrow)->applyFromArray($style_row);
        	$sheet->getStyle('E'.$numrow)->applyFromArray($style_row);
        	$sheet->getStyle('F'.$numrow)->applyFromArray($style_row);
        	$sheet->getStyle('G'.$numrow)->applyFromArray($style_row);
        	$sheet->getStyle('H'.$numrow)->applyFromArray($style_row);
        	$sheet->getStyle('I'.$numrow)->applyFromArray($style_row);
        	$sheet->getStyle('J'.$numrow)->applyFromArray($style_row);

      $no++; // Tambah 1 setiap kali looping
      $numrow++; // Tambah 1 setiap kali looping
  }
  $sheet->setCellValue('A'.$numrow, "Grand Total");
  $sheet->mergeCells('A'.$numrow.':H'.$numrow);
  $sheet->getStyle('A'.$numrow.':H'.$numrow)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
  $akhir_sum = $numrow-1;
  $sheet->setCellValue('I'.$numrow, '=SUM($I$3:I'.$akhir_sum.')');

  // Set width kolom
    $sheet->getColumnDimension('A')->setWidth(5); // Set width kolom nomor
    $sheet->getColumnDimension('B')->setWidth(10); // Set width kolom date
    $sheet->getColumnDimension('C')->setWidth(14); // Set width kolom loader
    $sheet->getColumnDimension('D')->setWidth(23); // Set width kolom type a
    $sheet->getColumnDimension('E')->setWidth(30); // Set width kolom job
    $sheet->getColumnDimension('F')->setWidth(12); // Set width kolom wh
    $sheet->getColumnDimension('G')->setWidth(10); // Set width kolom start
    $sheet->getColumnDimension('H')->setWidth(10); // Set width kolom end
    $sheet->getColumnDimension('I')->setWidth(10); // Set width kolom usage total
    $sheet->getColumnDimension('J')->setWidth(30); // Set width kolom operator

     // Set height semua kolom menjadi auto (mengikuti height isi dari kolommnya, jadi otomatis)
    $sheet->getDefaultRowDimension()->setRowHeight(-1);
    // Set orientasi kertas jadi LANDSCAPE
    $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
  // Set judul file excel nya
    $sheet->setTitle("Report Usage Report");
    // Proses file excel
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="Usage Report.xlsx"'); // Set nama file excel nya
    header('Cache-Control: max-age=0');
    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
}
}