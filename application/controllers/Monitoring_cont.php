<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . '../vendor/autoload.php'; // adjust path if needed

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Shared\Date;


class Monitoring_cont extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
    }

    // public function get_client()
    // {
    //     $start = $this->input->post('start');
    //     $length = $this->input->post('length');
    //     $searchValue = trim($this->input->post('search')['value']);
    //     $history = $this->input->post('history');

    //     $order = $this->input->post('order');
    //     $orderColumnIndex = isset($order[0]['column']) ? $order[0]['column'] : 0;
    //     $orderDir = isset($order[0]['dir']) ? $order[0]['dir'] : 'DESC';

    //     $columns = [
    //         0 => 'a.acc_no',
    //         1 => 'a.full_name',
    //         2 => 'a.address',
    //         3 => 'contact_no',
    //         4 => 'loan_count',
    //         5 => 'latest_running_balance',
    //         6 => 'a.date_added',
    //         7 => 'latest_due_date'
    //     ];

    //     $orderColumn = $columns[$orderColumnIndex];

    //     $subquery = '(SELECT loan_id, SUM(amt) AS payment_total FROM tbl_payment GROUP BY loan_id) as p';

    //     $this->db->select('
    //         a.id,
    //         a.acc_no,
    //         a.full_name,
    //         a.address,
    //         a.date_added,
    //         a.contact_no_1,
    //         a.contact_no_2,
    //         CONCAT(a.contact_no_1, " | ", a.contact_no_2) AS contact_no,
    //         COUNT(b.id) AS loan_count,
    //         COALESCE(SUM(
    //             CASE 
    //                 WHEN b.status = "overdue" THEN COALESCE(p.payment_total, 0)
    //                 ELSE b.capital_amt
    //             END
    //         ), 0) AS total_loan_amount,
    //         MAX(b.due_date) AS latest_due_date,
    //         (
    //             SELECT b2.capital_amt
    //             FROM tbl_loan b2
    //             WHERE b2.cl_id = a.id
    //             AND b2.status = "ongoing"
    //         ) AS latest_running_balance
    //     ', FALSE);

    //     $this->db->from('tbl_client as a');
    //     $this->db->join('tbl_loan as b', 'b.cl_id = a.id', 'left');
    //     $this->db->join($subquery, 'p.loan_id = b.id', 'left');

    //     if ($history) {
    //         $this->db->where('a.status', '1');
    //     } else {
    //         $this->db->where('a.status', '0');
    //     }

    //     $this->db->group_by('a.id');

    //     if ($history) {
    //         $this->db->where('a.status', '1');
    //     } else {
    //         $this->db->where('a.status', '0');
    //     }

    //     if (!empty($searchValue)) {
    //         $this->db->group_start();
    //         $this->db->like('a.full_name', $searchValue);
    //         $this->db->or_like('a.address', $searchValue);
    //         $this->db->or_like('a.contact_no_1', $searchValue);
    //         $this->db->or_like('a.contact_no_2', $searchValue);
    //         $this->db->or_like('a.date_added', $searchValue);
    //         $this->db->or_like('a.acc_no', $searchValue);
    //         $this->db->group_end();
    //     }

    //     $this->db->group_by('a.id');

    //     $this->db->order_by($orderColumn, $orderDir);

    //     $subQuery = clone $this->db;
    //     $recordsFiltered = $subQuery->get()->num_rows();

    //     $this->db->limit($length, $start);  

    //     $query = $this->db->get();
    //     $data = $query->result_array();

    //     echo json_encode([
    //         "draw" => intval($this->input->post('draw')),
    //         "recordsTotal" => $recordsFiltered,
    //         "recordsFiltered" => $recordsFiltered,
    //         "data" => $data
    //     ]);
    // }

    public function get_client()
    {
        $start = (int) $this->input->post('start');
        $length = (int) $this->input->post('length');
        $searchPost = $this->input->post('search');
        $searchValue = isset($searchPost['value']) ? trim($searchPost['value']) : '';
        $history = (int) $this->input->post('history');

        $order = $this->input->post('order');
        $orderIdx = isset($order[0]['column']) ? (int) $order[0]['column'] : 0;
        $orderDir = strtoupper($order[0]['dir'] ?? 'DESC');
        if (!in_array($orderDir, ['ASC', 'DESC']))
            $orderDir = 'DESC';

        $columns = [
            0 => 'a.acc_no',
            1 => 'a.full_name',
            2 => 'a.address',
            3 => 'contact_no',
            4 => 'loan_count',
            5 => 'latest_running_balance',
            6 => 'a.date_added',
            7 => 'latest_due_date',
        ];
        $orderColumn = $columns[$orderIdx] ?? 'a.id';

        $status = $history ? '1' : '0';

        // --- Total (unfiltered) ---
        $recordsTotal = $this->db
            ->where('status', $status)
            ->count_all_results('tbl_client');

        // --- Filtered count (same WHERE as main, no aggregates) ---
        $this->db->from('tbl_client as a')->where('a.status', $status);
        if ($searchValue !== '') {
            $this->db->group_start()
                ->like('a.full_name', $searchValue)
                ->or_like('a.address', $searchValue)
                ->or_like('a.contact_no_1', $searchValue)
                ->or_like('a.contact_no_2', $searchValue)
                ->or_like('a.date_added', $searchValue)
                ->or_like('a.acc_no', $searchValue)
                ->group_end();
        }
        $recordsFiltered = $this->db->count_all_results();

        // --- Main data query ---
        $this->db->select('
            a.id, 
            a.acc_no, 
            a.full_name, 
            a.address, 
            a.date_added,
            a.contact_no_1, 
            a.contact_no_2,
            CONCAT(a.contact_no_1, " | ", a.contact_no_2) AS contact_no,
            COUNT(DISTINCT CASE WHEN b.status = "completed" THEN b.id END) AS loan_count,
            COALESCE(SUM(
                CASE 
                    WHEN b.status = "overdue" THEN COALESCE(p.payment_total, 0)
                    ELSE b.capital_amt
                END
            ), 0) AS total_loan_amount,
            MAX(CASE WHEN b.status = "ongoing" THEN b.due_date END) AS latest_due_date,
            (
                SELECT b2.capital_amt FROM tbl_loan b2
                WHERE b2.cl_id = a.id AND b2.status = "ongoing"
                ORDER BY b2.id DESC LIMIT 1
            ) AS latest_running_balance
        ', FALSE)
            ->from('tbl_client as a')
            ->join('tbl_loan as b', 'b.cl_id = a.id', 'left')
            ->join(
                '(SELECT loan_id, SUM(amt) AS payment_total FROM tbl_payment GROUP BY loan_id) as p',
                'p.loan_id = b.id',
                'left'
            )
            ->where('a.status', $status)
            ->group_by('a.id')
            ->order_by($orderColumn, $orderDir, FALSE);

        if ($searchValue !== '') {
            $this->db->group_start()
                ->like('a.full_name', $searchValue)
                ->or_like('a.address', $searchValue)
                ->or_like('a.contact_no_1', $searchValue)
                ->or_like('a.contact_no_2', $searchValue)
                ->or_like('a.date_added', $searchValue)
                ->or_like('a.acc_no', $searchValue)
                ->group_end();
        }

        if ($length > 0) {
            $this->db->limit($length, $start);
        }

        $data = $this->db->get()->result_array();

        echo json_encode([
            'draw' => (int) $this->input->post('draw'),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }


    public function add_client()
    {
        $acc_no = $this->input->post('acc_no');
        $full_name_input = $this->input->post('full_name');

        $normalized_full_name = strtolower(str_replace([',', ' '], '', $full_name_input));

        $exists = $this->db
            ->where('acc_no', $acc_no)
            ->or_where("REPLACE(REPLACE(LOWER(full_name), ',', ''), ' ', '') = ", $normalized_full_name)
            ->get('tbl_client')
            ->row();

        if ($exists) {
            $message = '';

            $db_full_name_normalized = strtolower(str_replace([',', ' '], '', $exists->full_name));

            if ($exists->acc_no == $acc_no && $db_full_name_normalized == $normalized_full_name) {
                $message = 'Account number and full name already exist.';
            } elseif ($exists->acc_no == $acc_no) {
                $message = 'Account number already exists.';
            } elseif ($db_full_name_normalized == $normalized_full_name) {
                $message = 'Client with this full name already exists.';
            }

            echo json_encode([
                'status' => 'exist',
                'message' => $message
            ]);
            return;
        }

        $this->db->trans_start();

        $client_details = array(
            'acc_no' => $acc_no,
            'full_name' => $this->input->post('full_name'),
            'address' => $this->input->post('address'),
            'contact_no_1' => $this->input->post('contact_no_1'),
            'contact_no_2' => $this->input->post('contact_no_2'),
            'date_added' => $this->input->post('date_added'),
        );

        $this->db->insert('tbl_client', $client_details);
        $client_id = $this->db->insert_id();

        $start_date = $this->input->post('date_added');
        $due_date = date('Y-m-d', strtotime($start_date . ' +58 days'));

        $loan_details = array(
            'cl_id' => $client_id,
            'capital_amt' => $this->input->post('capital_amt'),
            'interest' => $this->input->post('interest'),
            'added_amt' => $this->input->post('added_amt'),
            'total_amt' => $this->input->post('total_amt'),
            'start_date' => $start_date,
            'due_date' => $due_date
        );

        $this->db->insert('tbl_loan', $loan_details);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to save client or loan record.'
            ]);
        } else {
            echo json_encode([
                'status' => 'success',
                'message' => 'Client and loan saved successfully.',
                'client_id' => $client_id
            ]);
        }
    }


    public function update_client()
    {
        $id = $this->input->post('id');

        $client_details = array(
            'acc_no' => $this->input->post('edit_acc_no'),
            'full_name' => $this->input->post('edit_full_name'),
            'address' => $this->input->post('edit_address'),
            'contact_no_1' => $this->input->post('edit_contact_no_1'),
            'contact_no_2' => $this->input->post('edit_contact_no_2'),
            'date_added' => $this->input->post('edit_start_date'),
        );

        $this->db->where('id', $id);
        $updated = $this->db->update('tbl_client', $client_details);

        if (!$updated) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to update client details.'
            ]);
        } else {
            echo json_encode([
                'status' => 'success',
                'message' => 'Client updated successfully.'
            ]);
        }
    }

    public function get_start_due_date()
    {
        $id = $this->input->post('id');

        $this->db->select("
            id,
            CONCAT(start_date, ' - ', due_date) AS date_to_pay,
            status
        ");

        $this->db->from('tbl_loan');
        $this->db->where('cl_id', $id);
        $this->db->order_by('id', 'DESC');

        $query = $this->db->get();
        echo json_encode([$query->result_array()]);
    }

    public function get_loan_details()
    {
        $id = $this->input->post('id');

        $this->db->select("
            a.capital_amt,
            a.interest,
            a.added_amt,
            a.total_amt,
            a.start_date,
            a.due_date,
            a.complete_date,
            a.status,
            b.payment_for,
            b.amt
        ");

        $this->db->from('tbl_loan as a');
        $this->db->join('tbl_payment as b', 'b.loan_id = a.id', 'left');
        $this->db->where('a.id', $id);

        $this->db->order_by('b.payment_for', 'ASC');

        $query = $this->db->get();
        echo json_encode($query->result_array());
    }

    public function save_payment()
    {
        $loan_id = $this->input->post('loan_id');
        $payment_for = $this->input->post('payment_for');
        $amount = $this->input->post('amount');

        $this->db->where('loan_id', $loan_id);
        $this->db->where('payment_for', $payment_for);
        $query = $this->db->get('tbl_payment');

        if ($query->num_rows() > 0) {
            $this->db->set('amt', $amount);
            $this->db->where('loan_id', $loan_id);
            $this->db->where('payment_for', $payment_for);
            $updated = $this->db->update('tbl_payment');

            if ($updated) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Payment updated successfully.'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Failed to update payment.'
                ]);
            }
        } else {
            $payment_details = array(
                'loan_id' => $loan_id,
                'payment_for' => $payment_for,
                'amt' => $amount
            );

            $inserted = $this->db->insert('tbl_payment', $payment_details);

            if ($inserted) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Payment inserted successfully.'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Failed to insert payment.'
                ]);
            }
        }
    }

    public function complete_payment()
    {
        $loan_id = $this->input->post('loan_id');
        $complete_date = $this->input->post('complete_date');
        $action = $this->input->post('action');
        $running_bal = $this->input->post('running_bal');
        $due_date = $this->input->post('due_date');
        $new_start_date = $this->input->post('new_start_date');
        $interest = $this->input->post('interest');
        $added_amt = $this->input->post('added_amt');
        $total_amt = $this->input->post('total_amt');

        $data = array(
            'complete_date' => $complete_date,
            'status' => 'completed'
        );

        if ($action === "ongoing") {
            $data['status'] = 'ongoing';
            $data['complete_date'] = NULL;
        } else if ($action === "overdue") {
            $data['status'] = 'overdue';
            $data['complete_date'] = $due_date;
        }

        $loan = $this->db->select('cl_id')
            ->from('tbl_loan')
            ->where('id', $loan_id)
            ->get()
            ->row();

        if (!$loan) {
            echo json_encode(['status' => 'error', 'message' => 'Loan not found']);
            return;
        }

        $this->db->where('id', $loan_id);
        $updated = $this->db->update('tbl_loan', $data);

        if ($updated && $action === "overdue") {

            $new_due_date = date('Y-m-d', strtotime($new_start_date . ' +58 days'));

            $new_loan_details = array(
                'cl_id' => $loan->cl_id,
                'capital_amt' => $running_bal,
                'interest' => $interest,
                'added_amt' => $added_amt,
                'total_amt' => $total_amt,
                'start_date' => $new_start_date,
                'due_date' => $new_due_date
            );

            $inserted = $this->db->insert('tbl_loan', $new_loan_details);
        }

        $inserted = false;

        if (!$updated) {
            echo json_encode(['status' => 'error']);
        } else {
            echo json_encode(['status' => 'success', 'data' => $inserted]);
        }
    }

    public function add_new_loan_same_client()
    {
        $cl_id = $this->input->post('cl_id');
        $capital_amt = $this->input->post('capital_amt');
        $interest = $this->input->post('interest');
        $added_amt = $this->input->post('added_amt');
        $total_amt = $this->input->post('total_amt');
        $start_date = $this->input->post('start_date');

        $due_date = date('Y-m-d', strtotime($start_date . ' +58 days'));

        $new_loan_details = array(
            'cl_id' => $cl_id,
            'capital_amt' => $capital_amt,
            'interest' => $interest,
            'added_amt' => $added_amt,
            'total_amt' => $total_amt,
            'start_date' => $start_date,
            'due_date' => $due_date
        );

        $inserted = $this->db->insert('tbl_loan', $new_loan_details);

        if ($inserted) {
            echo json_encode([
                'status' => 'success',
                'message' => 'New Loan inserted successfully.'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to insert new loan.'
            ]);
        }
    }

    public function update_loan_data()
    {
        $id = $this->input->post('loan_id');

        $loan_details = array(
            'capital_amt' => $this->input->post('header_capital_amt'),
            'interest' => $this->input->post('header_interest'),
            'added_amt' => $this->input->post('header_added_amt'),
            'total_amt' => $this->input->post('header_total_amt'),
            'start_date' => $this->input->post('header_loan_date'),
            'due_date' => $this->input->post('header_due_date')
        );

        $this->db->where('id', $id);
        $updated = $this->db->update('tbl_loan', $loan_details);

        if (!$updated) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to update loan details.'
            ]);
        } else {
            echo json_encode([
                'status' => 'success',
                'message' => 'Loan updated successfully.'
            ]);
        }
    }

    public function delete_id()
    {
        $id = $this->input->post('id');

        $data = [
            'status' => "1"
        ];

        $this->db->where('id', $id);
        $updated = $this->db->update('tbl_client', $data);

        if (!$updated) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to delete client record.'
            ]);
        } else {
            echo json_encode([
                'status' => 'success',
                'message' => 'Client data deleted successfully.',
            ]);
        }
    }

    public function recover_id()
    {
        $id = $this->input->post('id');
        $type = $this->input->post('type');

        $this->db->where('id', $id);

        $status = [
            'status' => '0'
        ];

        if ($type === "client") {
            $recovered = $this->db->update('tbl_client', $status);
        } else if ($type === "pull_out") {
            $recovered = $this->db->update('tbl_pull_out', $status);
        } else {
            $recovered = $this->db->update('tbl_expenses', $status);
        }

        if ($recovered) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Data recovered successfully.'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to recover data.'
            ]);
        }
    }
    public function delete_permanent()
    {
        $id = $this->input->post('id');
        $type = $this->input->post('type');

        $this->db->where('id', $id);

        if ($type === "client") {
            $deleted = $this->db->delete('tbl_client');
        } else if ($type === "pull_out") {
            $deleted = $this->db->delete('tbl_pull_out');
        } else if ($type === "expenses") {
            $deleted = $this->db->delete('tbl_expenses');
        }

        if ($deleted) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Data permanently deleted.'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to delete data.'
            ]);
        }
    }

    public function get_daily_report()
    {
        $selectedDate = $this->input->post('date');

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Column widths
        $sheet->getColumnDimension('A')->setWidth(15);
        $sheet->getColumnDimension('B')->setWidth(18);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(10);
        $sheet->getColumnDimension('G')->setWidth(17);
        $sheet->getColumnDimension('H')->setWidth(15);

        $loanData = $this->get_daily_data($selectedDate);

        $formattedDate = date('F j, Y', strtotime($selectedDate));
        $excelDateHeader = Date::PHPToExcel(strtotime($selectedDate . ' +1 day'));
        $previousDay = Date::PHPToExcel(strtotime($selectedDate));

        // Define the base data structure
        $data = [
            [$formattedDate],
            ["Payment", "", "", ""],
            ["Processing Fee", "", "", ""],
            ["EXCESS", "", "", "", "", "", "Rentrap Lending", ""],
            // 5 empty rows below EXCESS
            ["", "", "", ""],
            ["", "", "", "", "", "CASH COUNT", "", ""],
            ["", "", "", "", "", "PIECES", "DENOMINATION", "AMOUNT"],
            ["", "", "", ""],
            ["", "", "", ""],
            ["T O T A L - C P", "", "", ""],
            ["LESS : E X P E N S E S", "", "", ""],
            ["Gas", "", "", "",],
            ["Motor Shop", "", "", "", "", "", "", ""],
            ["Others", "", "", "", "", "", "", ""],
            ["", "", "", "", "", "", "", ""],
            ["", "", "", "", "", "", "", ""],
            ["", "", "", "", "", "", "", ""],
            ["", "", "", "", "", "TOTAL", "", "", ""],
            ["T O T A L E X P E N S E S", "", "", "", "", "", "", ""],
            ["Collector's Cash Remitt", "", $excelDateHeader, "", "", "", "", ""],
            ["Ending Cash on Hand", "", $previousDay, "", "", "", "", ""],
            ["", "", "", "", "", "", "", ""],
            ["TOTAL MONEY", "", "", ""],
            ["LESS(RELEASED)", "", "", ""],
            ["Date", "Name", "", "Amount"],
            ["", "", "", ""],
            ["", "", "", ""],
            ["", "", "", ""],
            ["", "", "", ""],
            ["", "", "", ""],
            ["", "", "", ""],
            ["", "", "", ""],
            ["", "", "", ""],
            ["", "", "", ""],
            ["", "", "", ""],
            ["TOTAL RELEASED", "", "", ""],
            ["", "", "", ""],
            ["LESS(PULLOUT)", "", "", ""],
            ["Capital", "10 % Profit Sharing", "Ticket", "Amount"],
            ["", "", "", ""],
            ["", "", "", ""],
            ["", "", "", ""],
            ["", "", "", ""],
            ["", "", "", ""],
            ["TOTAL PULLOUT", "", "", ""],
            ["ENDING CASH ONHAND", "", "", ""],
        ];

        // Write data to sheet
        $rowNumber = 1;
        foreach ($data as $row) {
            $col = 'A';
            foreach ($row as $cell) {
                $sheet->setCellValue($col . $rowNumber, $cell);
                $col++;
            }
            $rowNumber++;
        }

        // Calculate the starting row for loan data (after the 5 empty rows)
        // Original EXCESS was at row 4, now with 5 empty rows below it (rows 5-9)
        // T O T A L - C P now starts at row 10 instead of row 5
        $excelRow = 26; // Adjusted from 21 (added 3 rows due to 5 empty rows minus original spacing)

        foreach ($loanData as $loan) {
            if ($excelRow > 35) // Adjusted max row from 32 to 35
                break;

            $timestamp = strtotime($loan['start_date']);
            $excelDate = Date::PHPToExcel($timestamp) + 1;

            // Convert full name to title case
            $fullName = ucwords(strtolower($loan['full_name']));

            $sheet->setCellValue('A' . $excelRow, $excelDate);
            $sheet->getStyle('A' . $excelRow)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->setCellValue('B' . $excelRow, $fullName);
            $sheet->setCellValue('D' . $excelRow, (float) $loan['capital_amt']);
            $sheet->getStyle('D' . $excelRow)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $excelRow++;
        }

        // Calculate TOTAL RELEASED (now at row 36 instead of 33)
        $totalReleased = array_sum(array_column($loanData, 'capital_amt'));
        $sheet->setCellValue('D36', (float) $totalReleased); // Changed from D33 to D36

        // Update all number cells with new row references
        $numberCells = [
            'D1',
            'D2',
            'D3',
            'D4',
            'D5',
            'D6',
            'D7',
            'D8',
            'D9',
            'D10',
            'D11',
            'D12',
            'D13',
            'D14',
            'D15',
            'D16',
            'D17',
            'D18',
            'D19',
            'D20',
            'D21',
            'D22',
            'D23',
            'D24',
            'D25',
            'D26',
            'D27',
            'D28',
            'D29',
            'D30',
            'D31',
            'D32',
            'D33',
            'D34',
            'D35',
            'D36',
            'D37',
            'D38',
            'D39',
            'D40',
            'D41',
            'D42',
            'D43',
            'D44',
            'D45',
            'D46',
            'D47',
            'D48',
            'D49',
            'A40',
            'A41',
            'A42',
            'A43',
            'A44',
            'B40',
            'B41',
            'B42',
            'B43',
            'B44',
            'C40',
            'C41',
            'C42',
            'C43',
            'C44',
            'G11',
            'G12',
            'G13',
            'G14',
            'G15',
            'G16',
            'G17',
            'G18',
            'G19',
            'G20',
            'H11',
            'H12',
            'H13',
            'H14',
            'H15',
            'H16',
            'H17',
            'H18',
            'H19',
            'H20',
        ];

        foreach ($numberCells as $cell) {
            $sheet->getStyle($cell)->getNumberFormat()
                ->setFormatCode('#,##0.00');
            $sheet->getStyle($cell)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        // Update date cells
        $dateCells = [
            'A24',
            'A25',
            'A26',
            'A27',
            'A28',
            'A29',
            'A30',
            'A31',
            'A32',
            'A33',
            'A34',
            'A35',
            'C20',
            'C21'  // Adjusted row references
        ];
        foreach ($dateCells as $cell) {
            $sheet->getStyle($cell)->getNumberFormat()
                ->setFormatCode('mm/dd/yyyy');
        }

        // Update merge cells with new row numbers
        for ($row = 1; $row <= 9; $row++) {
            $sheet->mergeCells('A' . $row . ':C' . $row);
        }
        // Skip rows 5-9 (empty)
        for ($row = 10; $row <= 19; $row++) { // Adjusted range
            $sheet->mergeCells('A' . $row . ':C' . $row);
        }
        $sheet->mergeCells('G4:H4');
        $sheet->mergeCells('F5:H5'); // LEAH MAE GUCOR
        $sheet->mergeCells('F6:H6'); // CASH COUNT
        for ($row = 20; $row <= 21; $row++) { // Adjusted from 15-16 to 20-21
            $sheet->mergeCells('A' . $row . ':B' . $row);
        }
        $sheet->mergeCells('A22:D22'); // TOTAL MONEY
        for ($row = 23; $row <= 24; $row++) { // LESS(RELEASED) and Date row
            $sheet->mergeCells('A' . $row . ':C' . $row);
        }
        $sheet->mergeCells('F18:G18'); // TOTAL
        for ($row = 25; $row <= 35; $row++) { // Loan data rows (adjusted from 20-32)
            $sheet->mergeCells('B' . $row . ':C' . $row);
        }
        $sheet->mergeCells('A36:C36'); // TOTAL RELEASED
        $sheet->mergeCells('A37:D37'); // Empty row
        $sheet->mergeCells('A38:C38'); // LESS(PULLOUT)
        $sheet->mergeCells('A45:C45'); // TOTAL PULLOUT (adjusted from 42 to 45)
        $sheet->mergeCells('A46:C46'); // ENDING CASH ONHAND (adjusted from 43 to 46)

        // Apply center alignment with updated rows
        $sheet->getStyle('A1:C19')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F3:H18')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F23:G23')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A20:B21')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C20:C21')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A23:C24')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A25:D25')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A26:A35')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C26:C35')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A36:C36')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A38:C38')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A39:C39')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A40:C44')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A45:C45')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A46:C46')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Update formulas with new row references
        $sheet->setCellValue('D10', '=SUM(D2:D9)'); // T O T A L - C P (was D5)

        $lastRow = 18; // Row just before D19
        $sheet->setCellValue('D19', '=SUM(D12:D' . $lastRow . ')'); // T O T A L E X P E N S E S

        $sheet->setCellValue('D20', '=D10-D19'); // Collector's Cash Remitt (was D15)

        $sheet->setCellValue('D23', '=SUM(D20,D21)'); // TOTAL MONEY (was D18)

        $lastRow = 35; // Row just before D36
        $sheet->setCellValue('D36', '=SUM(D26:D' . $lastRow . ')'); // TOTAL RELEASED

        $sheet->setCellValue('D40', '=SUM(A40,B40,C40)');
        $sheet->setCellValue('D41', '=SUM(A41,B41,C41)');
        $sheet->setCellValue('D42', '=SUM(A42,B42,C42)');
        $sheet->setCellValue('D43', '=SUM(A43,B43,C43)');
        $sheet->setCellValue('D44', '=SUM(A44,B44,C44)');

        $lastRow = 44; // Row just before D45
        $sheet->setCellValue('D45', '=SUM(D40:D' . $lastRow . ')'); // TOTAL PULLOUT

        $sheet->setCellValue('D46', '=D23-D36-D45'); // ENDING CASH ONHAND

        // Update denomination rows (shifted down by 3 rows)
        $denominationValues = [1000, 500, 200, 100, 50, 20, 10, 5, 1, 0.25];

        for ($row = 8; $row <= 17; $row++) { // Changed from 8-17 to 11-20
            $index = $row - 8;

            $sheet->setCellValue('G' . $row, $denominationValues[$index]);
            $sheet->getStyle('G' . $row)->getNumberFormat()
                ->setFormatCode('#,##0.00');

            $sheet->setCellValue('H' . $row, '=IF(F' . $row . '="","",F' . $row . '*G' . $row . ')');
            $sheet->getStyle('H' . $row)->getNumberFormat()
                ->setFormatCode('#,##0.00');
        }

        $sheet->setCellValue('H18', '=SUM(H8:H17)'); // Total cash count (was H18)
        $sheet->getStyle('H18')->getNumberFormat()
            ->setFormatCode('#,##0.00');

        // Update danger cells
        $dangerCells = [
            'A11',
            'D10',
            'D12',
            'D13',
            'D14',
            'D15',
            'D16',
            'D17',
            'D18',
            'D19',
            'A19',
            'A24',
            'D36',
            'A38',
            'D45',
            'A46',
            'D46'
        ];

        foreach ($dangerCells as $cell) {
            $sheet->getStyle($cell)->getFont()
                ->setBold(true)
                ->getColor()->setARGB(Color::COLOR_RED);
        }

        // Update bold rows
        $totalRows = ['D2', 'D3', 'D4', 'D5', 'D6', 'D7', 'D8', 'D9', 'D10', 'D20', 'D21', 'A22', 'D21', 'D23', 'A25', 'B25', 'D25', 'A36', 'A39', 'B39', 'C39', 'D39', 'A45', 'A46', 'F7', 'G7', 'H7', 'F21', 'H18', 'G4', 'F5', 'F6', 'A10', 'A20', 'A21', 'D46', 'A2', 'A23', 'F18'];
        foreach ($totalRows as $cell) {
            $sheet->getStyle($cell)->getFont()->setBold(true);
        }

        // Update borders with new row numbers
        $sheet->getStyle('A1:D24')->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('F3:H5')->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('F6:H6')->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('F18:G18')->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('H18:H18')->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('F7:H18')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('A25:D35')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('A36:D36')->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('A37:D38')->getBorders()->getRight()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('A39:D44')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('A45:D45')->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('A46:D46')->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THIN);

        // Style for title row
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setRGB('6ECF50');

        $sheet->getStyle('D20')->getFill() // Collector's Cash Remitt (was D15)
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setRGB('FF66CC');

        $sheet->getStyle('D46')->getFill() // ENDING CASH ONHAND (was D43)
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setRGB('FF66CC');

        $writer = new Xlsx($spreadsheet);

        if (ob_get_length())
            ob_clean();

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Daily_Report_' . $formattedDate . '.xlsx"');
        header('Cache-Control: max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');

        $writer->save('php://output');
        exit;
    }

    public function get_monthly_report()
    {
        $selectedDate = $this->input->post('date');

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Column widths
        $sheet->getColumnDimension('A')->setWidth(15);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(15);
        $sheet->getColumnDimension('G')->setWidth(15);

        $loanData = $this->get_monthly_data($selectedDate);
        $loanDataPayment = $this->get_monthly_data_payments($selectedDate);
        $expensesData = $this->get_monthly_expenses($selectedDate);
        $pullOutData = $this->get_monthly_pullout($selectedDate);

        $formattedDate = date('F Y', strtotime($selectedDate));

        $data = [
            [$formattedDate],
            ["Collection", "Release", "Interest", "Expenses", "Pull Out Capital", "Profit Sharing", "Christmas"],
            ["", "", "", "", "", "", ""]

        ];

        $rowNumber = 1;
        foreach ($data as $row) {
            $col = 'A';
            foreach ($row as $cell) {
                $sheet->setCellValue($col . $rowNumber, $cell);
                $col++;
            }
            $rowNumber++;
        }

        $excelRow = 3;

        $sheet->setCellValue('A' . $excelRow, (float) $loanDataPayment['total_payment']);
        $sheet->getStyle('A' . $excelRow)->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A' . $excelRow)
            ->getNumberFormat()
            ->setFormatCode('#,##0.00');

        $sheet->setCellValue('B' . $excelRow, (float) $loanData['total_capital_amt']);
        $sheet->getStyle('B' . $excelRow)->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('B' . $excelRow)
            ->getNumberFormat()
            ->setFormatCode('#,##0.00');

        $calculation = (float) $loanData['total_amt'] -
            (float) $loanData['total_capital_amt'] -
            (float) $loanData['total_added_amt'];

        $sheet->setCellValue('C' . $excelRow, $calculation);
        $sheet->getStyle('C' . $excelRow)->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C' . $excelRow)
            ->getNumberFormat()
            ->setFormatCode('#,##0.00');

        $sheet->setCellValue('D' . $excelRow, (float) $expensesData['total_expenses']);
        $sheet->getStyle('D' . $excelRow)->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('D' . $excelRow)
            ->getNumberFormat()
            ->setFormatCode('#,##0.00');

        $sheet->setCellValue('E' . $excelRow, (float) $pullOutData['total_capital_pullout']);
        $sheet->getStyle('E' . $excelRow)->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('E' . $excelRow)
            ->getNumberFormat()
            ->setFormatCode('#,##0.00');

        $sheet->setCellValue('F' . $excelRow, (float) $pullOutData['total_profit_share']);
        $sheet->getStyle('F' . $excelRow)->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('F' . $excelRow)
            ->getNumberFormat()
            ->setFormatCode('#,##0.00');

        $sheet->setCellValue('G' . $excelRow, (float) $pullOutData['total_christmas']);
        $sheet->getStyle('G' . $excelRow)->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('G' . $excelRow)
            ->getNumberFormat()
            ->setFormatCode('#,##0.00');

        $sheet->mergeCells('A1:G1');
        $sheet->getStyle('A1:G1' . $excelRow)->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle('A1:G3')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        $totalRows = ['A2', 'B2', 'C2', 'D2', 'E2', 'F2', 'G2'];
        foreach ($totalRows as $cell) {
            $sheet->getStyle($cell)->getFont()->setBold(true);
        }

        $dangerCells = ['A3', 'B3', 'C3', 'D3', 'E3', 'F3', 'G3'];

        foreach ($dangerCells as $cell) {
            $sheet->getStyle($cell)->getFont()
                ->setBold(true)
                ->getColor()->setARGB(Color::COLOR_RED);
        }

        $writer = new Xlsx($spreadsheet);

        // Clear any previous output
        if (ob_get_length())
            ob_clean();

        // Set download headers - this triggers browser's Save As dialog
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Monthly_Report_' . $formattedDate . '.xlsx"');
        header('Cache-Control: max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');

        // Save directly to browser - user gets Save As dialog
        $writer->save('php://output');
        // NO JSON response! This sends the Excel file directly.
        exit;
    }

    public function formatWeekRange($selectedDate)
    {
        // Get Monday and Sunday of the week
        $monday = date('Y-m-d', strtotime('monday this week', strtotime($selectedDate)));
        $sunday = date('Y-m-d', strtotime('sunday this week', strtotime($selectedDate)));

        // Format the range
        $startMonth = date('M', strtotime($monday));
        $endMonth = date('M', strtotime($sunday));
        $startDay = date('j', strtotime($monday));
        $endDay = date('j', strtotime($sunday));
        $startYear = date('Y', strtotime($monday));
        $endYear = date('Y', strtotime($sunday));

        if ($startMonth === $endMonth && $startYear === $endYear) {
            // Same month and year: "Feb 9 - 14, 2026"
            return "$startMonth $startDay - $endDay, $startYear";
        } else if ($startYear === $endYear) {
            // Different months, same year: "Feb 28 - Mar 5, 2026"
            return "$startMonth $startDay - $endMonth $endDay, $startYear";
        } else {
            // Different years: "Dec 28, 2026 - Jan 3, 2027"
            return "$startMonth $startDay, $startYear - $endMonth $endDay, $endYear";
        }
    }
    // public function get_weekly_report()
    // {
    //     $selectedDate = $this->input->post('date');

    //     $spreadsheet = new Spreadsheet();
    //     $sheet = $spreadsheet->getActiveSheet();

    //     // Column widths
    //     $sheet->getColumnDimension('A')->setWidth(15);
    //     $sheet->getColumnDimension('B')->setWidth(18);
    //     $sheet->getColumnDimension('C')->setWidth(15);
    //     $sheet->getColumnDimension('D')->setWidth(15);
    //     $sheet->getColumnDimension('E')->setWidth(15);
    //     $sheet->getColumnDimension('F')->setWidth(10);
    //     $sheet->getColumnDimension('G')->setWidth(17);
    //     $sheet->getColumnDimension('H')->setWidth(15);

    //     $loanData = $this->get_weekly_data($selectedDate);
    //     $expData = $this->get_weekly_expenses($selectedDate);

    //     $totalAmount = $loanData['total_amt'];
    //     $totalCapitalAmount = $loanData['total_capital_amt'];
    //     $totalExpAmount = $expData['total_exp'];

    //     $weekRange = $this->formatWeekRange($selectedDate);

    //     $data = [
    //         [$weekRange],
    //         ["Payment", "", "", $totalAmount],
    //         ["Excess", "", "", ""],
    //         ["PAYMENT", "", "", ""],
    //         ["TOTAL COLLECTION", "", "", ""],
    //         ["Onhand Last Week", "", "", ""],
    //         ["", "", "", ""],
    //         ["Total Cash", "", "", ""],
    //         ["Release", "", "", "$totalCapitalAmount"],
    //         ["Operation Exp", "", "", "$totalExpAmount"],
    //         ["", "", "", ""],
    //         ["SALARY", "", "", ""],
    //         ["", "", "", ""],
    //         ["", "", "", ""],
    //         ["", "", "", ""],
    //         ["TOTAL DEDUCTIONS", "", "", ""],
    //         ["", "", "", ""],
    //         ["NET CASH ONHAND", "", "", ""],
    //         ["", "", "", ""],
    //         ["Capital", "10 % Profit Sharing", "Ticket", "Amount"],
    //         ["", "", "", ""],
    //         ["", "", "", ""],
    //         ["", "", "", ""],
    //         ["", "", "", ""],
    //         ["", "", "", ""],
    //         ["TOTAL PULLOUT", "", "", ""],
    //         ["ENDING CASH ONHAND", "", "", ""],
    //     ];

    //     // Write data to sheet
    //     $rowNumber = 1;
    //     foreach ($data as $row) {
    //         $col = 'A';
    //         foreach ($row as $cell) {
    //             $sheet->setCellValue($col . $rowNumber, $cell);
    //             $col++;
    //         }
    //         $rowNumber++;
    //     }

    //     // Apply number formatting to ALL number cells
    //     $numberCells = [
    //         'D1',
    //         'D2',
    //         'D3',
    //         'D4',
    //         'D5',
    //         'D6',
    //         'D7',
    //         'D8',
    //         'D9',
    //         'D10',
    //         'D11',
    //         'D12',
    //         'D13',
    //         'D14',
    //         'D15',
    //         'D16',
    //         'D17',
    //         'D18',
    //         'D19',
    //         'D20',
    //         'D21',
    //         'D22',
    //         'D23',
    //         'D24',
    //         'D25',
    //         'D26',
    //         'D27'
    //     ];

    //     foreach ($numberCells as $cell) {
    //         $sheet->getStyle($cell)->getNumberFormat()
    //             ->setFormatCode('#,##0.00');
    //         $sheet->getStyle($cell)->getAlignment()
    //             ->setHorizontal(Alignment::HORIZONTAL_CENTER);
    //     }

    //     // Merge cells
    //     $sheet->mergeCells('A1:D1');
    //     for ($row = 2; $row <= 16; $row++) {
    //         $sheet->mergeCells('A' . $row . ':C' . $row);
    //     }
    //     $sheet->mergeCells('A17:D17');
    //     $sheet->mergeCells('A18:C18');
    //     $sheet->mergeCells('A26:C26');
    //     $sheet->mergeCells('A27:C27');

    //     // Apply center alignment
    //     $sheet->getStyle('A1:C19')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    //     $sheet->getStyle('A20:D25')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    //     $sheet->getStyle('A26:D27')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

    //     // Style for title row
    //     $sheet->getStyle('A1')->getFont()->setBold(true);
    //     $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    //     $sheet->getStyle('A1')->getFill()
    //         ->setFillType(Fill::FILL_SOLID)
    //         ->getStartColor()
    //         ->setRGB('6ECF50');

    //     $sheet->getStyle('A5:D5')->getFill()
    //         ->setFillType(Fill::FILL_SOLID)
    //         ->getStartColor()
    //         ->setRGB('FF66CC');

    //     $dangerCells = [
    //         'A16',
    //         'D16'
    //     ];

    //     foreach ($dangerCells as $cell) {
    //         $sheet->getStyle($cell)->getFont()
    //             ->setBold(true)
    //             ->getColor()->setARGB(Color::COLOR_RED);
    //     }

    //     $totalRows = ['A2', 'D2', 'A5', 'A6', 'D5', 'A8', 'D8', 'A18', 'D18', 'A20', 'B20', 'C20', 'D20', 'A26', 'A27', 'D26', 'D27'];
    //     foreach ($totalRows as $cell) {
    //         $sheet->getStyle($cell)->getFont()->setBold(true);
    //     }

    //     // Borders - UPDATED ROW NUMBERS
    //     $sheet->getStyle('A1:D15')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
    //     $sheet->getStyle('D16:D16')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN);
    //     $sheet->getStyle('D18:D18')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN);
    //     // $sheet->getStyle('D1:D15')->getBorders()->getLeft()->setBorderStyle(Border::BORDER_THIN);
    //     $sheet->getStyle('A20:D25')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
    //     $sheet->getStyle('A26:D26')->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THIN);
    //     $sheet->getStyle('A27:D27')->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THIN);


    //     $lastRow = 4; // Row just before D5
    //     $sheet->setCellValue('D5', '=SUM(D2:D' . $lastRow . ')');

    //     $sheet->setCellValue('D8', '=SUM(D5,D6)');

    //     $lastRow = 15; // Row just before D16
    //     $sheet->setCellValue('D16', '=SUM(D9:D' . $lastRow . ')');

    //     $sheet->setCellValue('D18', '=SUM(D15,D16)');

    //     $sheet->setCellValue('D18', '=D8-D16');

    //     $sheet->setCellValue('D21', '=SUM(A21,B21,C21)');
    //     $sheet->setCellValue('D22', '=SUM(A22,B22,C22)');
    //     $sheet->setCellValue('D23', '=SUM(A23,B23,C23)');
    //     $sheet->setCellValue('D24', '=SUM(A24,B24,C24)');
    //     $sheet->setCellValue('D25', '=SUM(A25,B25,C25)');

    //     $lastRow = 25; // Row just before D26
    //     $sheet->setCellValue('D26', '=SUM(D21:D' . $lastRow . ')');

    //     $sheet->setCellValue('D27', '=D18-D26');

    //     // $saveFolder = "C:/laragon/www/WEEKLY_REPORT";
    //     // if (!is_dir($saveFolder))
    //     //     mkdir($saveFolder, 0777, true);

    //     // $filePath = $saveFolder . "/" . $weekRange . ".xlsx";

    //     // if (file_exists($filePath)) {
    //     //     $response = [
    //     //         'status' => 'warning',
    //     //         'message' => 'Weekly report for ' . $weekRange . ' has already been generated.',
    //     //     ];

    //     //     echo json_encode($response);
    //     //     return;
    //     // }

    //     // $writer = new Xlsx($spreadsheet);
    //     // $writer->save($filePath);

    //     // if ($writer) {
    //     //     echo json_encode([
    //     //         'status' => 'success'
    //     //     ]);
    //     // } else {
    //     //     echo json_encode([
    //     //         'status' => 'error'
    //     //     ]);
    //     // }

    //     $writer = new Xlsx($spreadsheet);

    //     // Clear any previous output
    //     if (ob_get_length())
    //         ob_clean();

    //     // Set download headers - this triggers browser's Save As dialog
    //     header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    //     header('Content-Disposition: attachment;filename="Weekly_Report_' . $weekRange . '.xlsx"');
    //     header('Cache-Control: max-age=0');
    //     header('Pragma: no-cache');
    //     header('Expires: 0');

    //     // Save directly to browser - user gets Save As dialog
    //     $writer->save('php://output');
    //     // NO JSON response! This sends the Excel file directly.
    //     exit;
    // }
    public function get_weekly_report()
    {
        $selectedDate = $this->input->post('date');

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Column widths
        $sheet->getColumnDimension('A')->setWidth(15);
        $sheet->getColumnDimension('B')->setWidth(18);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(10);
        $sheet->getColumnDimension('G')->setWidth(17);
        $sheet->getColumnDimension('H')->setWidth(15);

        $loanData = $this->get_weekly_data($selectedDate);
        $expData = $this->get_weekly_expenses($selectedDate);

        $totalAmount = $loanData['total_amt'];
        $totalCapitalAmount = $loanData['total_capital_amt'];
        $totalExpAmount = $expData['total_exp'];

        $weekRange = $this->formatWeekRange($selectedDate);

        $data = [
            [$weekRange],                                  // 1
            ["Payment", "", "", $totalAmount],             // 2
            ["", "", "", ""],                              // 3  <-- NEW
            ["", "", "", ""],                              // 4  <-- NEW
            ["", "", "", ""],                              // 5  <-- NEW
            ["", "", "", ""],                              // 6  <-- NEW
            ["", "", "", ""],                              // 7  <-- NEW
            ["Excess", "", "", ""],                        // 8
            ["PAYMENT", "", "", ""],                       // 9
            ["TOTAL COLLECTION", "", "", ""],              // 10
            ["Onhand Last Week", "", "", ""],              // 11
            ["", "", "", ""],                              // 12
            ["Total Cash", "", "", ""],                    // 13
            ["Release", "", "", "$totalCapitalAmount"],    // 14
            ["Operation Exp", "", "", "$totalExpAmount"],  // 15
            ["", "", "", ""],                              // 16
            ["SALARY", "", "", ""],                        // 17
            ["", "", "", ""],                              // 18
            ["", "", "", ""],                              // 19
            ["", "", "", ""],                              // 20
            ["TOTAL DEDUCTIONS", "", "", ""],              // 21
            ["", "", "", ""],                              // 22
            ["NET CASH ONHAND", "", "", ""],               // 23
            ["", "", "", ""],                              // 24
            ["Capital", "10 % Profit Sharing", "Ticket", "Amount"], // 25
            ["", "", "", ""],                              // 26
            ["", "", "", ""],                              // 27
            ["", "", "", ""],                              // 28
            ["", "", "", ""],                              // 29
            ["", "", "", ""],                              // 30
            ["TOTAL PULLOUT", "", "", ""],                 // 31
            ["ENDING CASH ONHAND", "", "", ""],            // 32
        ];

        // Write data to sheet
        $rowNumber = 1;
        foreach ($data as $row) {
            $col = 'A';
            foreach ($row as $cell) {
                $sheet->setCellValue($col . $rowNumber, $cell);
                $col++;
            }
            $rowNumber++;
        }

        // Apply number formatting to ALL number cells (rows 1..32 column D)
        $numberCells = [];
        for ($r = 1; $r <= 32; $r++) {
            $numberCells[] = 'D' . $r;
        }

        foreach ($numberCells as $cell) {
            $sheet->getStyle($cell)->getNumberFormat()
                ->setFormatCode('#,##0.00');
            $sheet->getStyle($cell)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        // Merge cells
        $sheet->mergeCells('A1:D1');
        for ($row = 2; $row <= 21; $row++) {
            $sheet->mergeCells('A' . $row . ':C' . $row);
        }
        $sheet->mergeCells('A22:D22');
        $sheet->mergeCells('A23:C23');
        $sheet->mergeCells('A31:C31');
        $sheet->mergeCells('A32:C32');

        // Apply center alignment
        $sheet->getStyle('A1:C24')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A25:D30')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A31:D32')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Style for title row
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setRGB('6ECF50');

        $sheet->getStyle('A10:D10')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()
            ->setRGB('FF66CC');

        $dangerCells = [
            'A21',
            'D21'
        ];

        foreach ($dangerCells as $cell) {
            $sheet->getStyle($cell)->getFont()
                ->setBold(true)
                ->getColor()->setARGB(Color::COLOR_RED);
        }

        $totalRows = [
            'A2',
            'D2',
            'A10',
            'A11',
            'D10',
            'A13',
            'D13',
            'A23',
            'D23',
            'A25',
            'B25',
            'C25',
            'D25',
            'A31',
            'A32',
            'D31',
            'D32'
        ];
        foreach ($totalRows as $cell) {
            $sheet->getStyle($cell)->getFont()->setBold(true);
        }

        // Borders - UPDATED ROW NUMBERS
        $sheet->getStyle('A1:D20')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('D21:D21')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('D23:D23')->getBorders()->getBottom()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('A25:D30')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('A31:D31')->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THIN);
        $sheet->getStyle('A32:D32')->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THIN);

        // ---- Formulas (coordinates shifted +5) ----
        // TOTAL COLLECTION (row 10) = sum of Payment..row before it (D2:D9)
        $sheet->setCellValue('D10', '=SUM(D2:D9)');

        // Total Cash (row 13) = TOTAL COLLECTION + Onhand Last Week
        $sheet->setCellValue('D13', '=SUM(D10,D11)');

        // TOTAL DEDUCTIONS (row 21) = sum of D14..D20 (Release + Operation Exp + Salary area)
        $sheet->setCellValue('D21', '=SUM(D14:D20)');

        // NET CASH ONHAND (row 23) = Total Cash - Total Deductions
        $sheet->setCellValue('D23', '=D13-D21');

        // Pullout rows 26..30 = sum of A,B,C per row
        $sheet->setCellValue('D26', '=SUM(A26,B26,C26)');
        $sheet->setCellValue('D27', '=SUM(A27,B27,C27)');
        $sheet->setCellValue('D28', '=SUM(A28,B28,C28)');
        $sheet->setCellValue('D29', '=SUM(A29,B29,C29)');
        $sheet->setCellValue('D30', '=SUM(A30,B30,C30)');

        // TOTAL PULLOUT (row 31)
        $sheet->setCellValue('D31', '=SUM(D26:D30)');

        // ENDING CASH ONHAND (row 32)
        $sheet->setCellValue('D32', '=D23-D31');

        $writer = new Xlsx($spreadsheet);

        if (ob_get_length())
            ob_clean();

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Weekly_Report_' . $weekRange . '.xlsx"');
        header('Cache-Control: max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');

        $writer->save('php://output');
        exit;
    }
    private function get_daily_data($selectedDate)
    {
        $year = date('Y', strtotime($selectedDate));

        $sql = "
            WITH loan_data AS (
                SELECT 
                    l.capital_amt,
                    l.start_date,
                    l.cl_id,
                    LAG(l.status) OVER (PARTITION BY l.cl_id ORDER BY l.id) AS prev_status
                FROM 
                    tbl_loan l
                WHERE 
                    YEAR(l.start_date) = ?
            ),
            original_loans AS (
                SELECT 
                    ld.capital_amt,
                    ld.start_date,
                    ld.cl_id
                FROM loan_data ld
                INNER JOIN tbl_client c ON c.id = ld.cl_id
                WHERE (ld.prev_status IS NULL OR ld.prev_status = 'completed')
                AND c.status != '1'
            )
            SELECT 
                capital_amt,
                start_date,
                (SELECT full_name FROM tbl_client WHERE id = cl_id) AS full_name
            FROM original_loans
            WHERE start_date = ?
        ";

        $query = $this->db->query($sql, array($year, $selectedDate));
        return $query->result_array();
    }

    private function get_weekly_data($selectedDate)
    {
        $monday = date('Y-m-d', strtotime('monday this week', strtotime($selectedDate)));
        $sunday = date('Y-m-d', strtotime('sunday this week', strtotime($selectedDate)));
        $year = date('Y', strtotime($selectedDate));

        // Query for payments (existing - no change needed)
        $this->db->select('SUM(a.amt) as total_amt');
        $this->db->from('tbl_payment as a');
        $this->db->join('tbl_loan as b', 'b.id = a.loan_id');
        $this->db->join('tbl_client as c', 'c.id = b.cl_id');
        $this->db->where("a.payment_for >=", $monday);
        $this->db->where("a.payment_for <=", $sunday);
        $this->db->where("a.payment_for BETWEEN DATE_ADD(b.start_date, INTERVAL 1 DAY) AND b.due_date", NULL, FALSE);
        $payment_query = $this->db->get();
        $payment_result = $payment_query->row_array();

        // Query for new loans created this week - with restructured logic (original capitals only)
        $sql = "
            WITH loan_data AS (
                SELECT 
                    l.capital_amt,
                    l.start_date,
                    LAG(l.status) OVER (PARTITION BY l.cl_id ORDER BY l.id) AS prev_status
                FROM 
                    tbl_loan l
                WHERE 
                    YEAR(l.start_date) = ?
            ),
            original_loans AS (
                SELECT 
                    capital_amt,
                    start_date
                FROM loan_data
                WHERE prev_status IS NULL OR prev_status = 'completed'
            )
            SELECT 
                SUM(capital_amt) AS total_capital_amt
            FROM original_loans
            WHERE start_date BETWEEN ? AND ?
        ";

        $query = $this->db->query($sql, array($year, $monday, $sunday));
        $loan_result = $query->row_array();

        return [
            'total_amt' => $payment_result['total_amt'] ?? 0,
            'total_capital_amt' => $loan_result['total_capital_amt'] ?? 0
        ];
    }

    private function get_weekly_expenses($selectedDate)
    {
        $monday = date('Y-m-d', strtotime('monday this week', strtotime($selectedDate)));
        $sunday = date('Y-m-d', strtotime('sunday this week', strtotime($selectedDate)));

        $this->db->select('
           sum(amt) as total_exp
        ');

        $this->db->from('tbl_expenses');
        $this->db->where('status !=', '1');
        $this->db->where("date_added >=", $monday);
        $this->db->where("date_added <=", $sunday);

        $query = $this->db->get();
        return $query->row_array();
    }

    private function get_monthly_data($selectedDate)
    {
        $startMonth = date('Y-m-01', strtotime($selectedDate));
        $endMonth = date('Y-m-t', strtotime($selectedDate));
        $year = date('Y', strtotime($selectedDate));
        $month = date('m', strtotime($selectedDate));

        $sql = "
            WITH loan_data AS (
                SELECT 
                    l.capital_amt,
                    l.added_amt,
                    l.total_amt,
                    l.start_date,
                    LAG(l.status) OVER (PARTITION BY l.cl_id ORDER BY l.id) AS prev_status
                FROM 
                    tbl_loan l
                WHERE 
                    YEAR(l.start_date) = ?  -- Use full year to properly determine original vs restructured
            ),
            original_loans AS (
                SELECT 
                    capital_amt,
                    added_amt,
                    total_amt,
                    start_date
                FROM loan_data
                WHERE prev_status IS NULL OR prev_status = 'completed'
            )
            SELECT 
                SUM(capital_amt) AS total_capital_amt,
                SUM(added_amt) AS total_added_amt,
                SUM(total_amt) AS total_amt
            FROM original_loans
            WHERE start_date BETWEEN ? AND ?  -- Filter by date range after determining original
        ";

        $query = $this->db->query($sql, array($year, $startMonth, $endMonth));
        return $query->row_array();
    }

    private function get_monthly_data_payments($selectedDate)
    {
        $startMonth = date('Y-m-01', strtotime($selectedDate));
        $endMonth = date('Y-m-t', strtotime($selectedDate));

        $this->db->select('
        SUM(IFNULL(b.amt,0)) as total_payment
    ');

        $this->db->from('tbl_loan as a');
        $this->db->join('tbl_payment as b', 'b.loan_id = a.id');
        $this->db->join('tbl_client as c', 'c.id = a.cl_id');

        $this->db->where('b.payment_for >=', $startMonth);
        $this->db->where('b.payment_for <=', $endMonth);
        $this->db->where('c.status !=', '1');
        $this->db->where("b.payment_for BETWEEN DATE_ADD(a.start_date, INTERVAL 1 DAY) AND a.due_date", NULL, FALSE);

        return $this->db->get()->row_array();
    }

    private function get_monthly_expenses($selectedDate)
    {
        $startMonth = date('Y-m-01', strtotime($selectedDate));
        $endMonth = date('Y-m-t', strtotime($selectedDate));

        $this->db->select('
            SUM(amt) as total_expenses
        ');

        $this->db->from('tbl_expenses');

        $this->db->where('date_added >=', $startMonth);
        $this->db->where('date_added <=', $endMonth);
        $this->db->where('status !=', '1');

        return $this->db->get()->row_array();
    }

    private function get_monthly_pullout($selectedDate)
    {
        $startMonth = date('Y-m-01', strtotime($selectedDate));
        $endMonth = date('Y-m-t', strtotime($selectedDate));

        $this->db->select('
            SUM(pull_out_capital) as total_capital_pullout,
            SUM(profit_share) as total_profit_share,
            SUM(christmas) as total_christmas,
        ');

        $this->db->from('tbl_pull_out');

        $this->db->where('date_added >=', $startMonth);
        $this->db->where('date_added <=', $endMonth);
        $this->db->where('status !=', '1');

        return $this->db->get()->row_array();
    }
    public function get_bulk_payment()
    {
        $date = $this->input->post('date');

        $this->db->select('
        a.id as loan_id,
        a.start_date,
        a.due_date,
        b.id as client_id,
        b.full_name,
        b.acc_no
    ');
        $this->db->from('tbl_loan as a');
        $this->db->join('tbl_client as b', 'b.id = a.cl_id');
        $this->db->where("'$date' >= DATE_ADD(a.start_date, INTERVAL 1 DAY)", NULL, FALSE);
        $this->db->where("'$date' <= a.due_date", NULL, FALSE);
        $this->db->where('a.status', 'ongoing');
        $this->db->where('b.status !=', '1');
        $this->db->order_by('b.acc_no', 'ASC');

        $query = $this->db->get();
        $clients = $query->result_array();

        foreach ($clients as &$client) {
            $loan_id = $client['loan_id'];

            $this->db->select('amt');
            $this->db->from('tbl_payment');
            $this->db->where('loan_id', $loan_id);
            $this->db->where('payment_for', $date);
            $payment_query = $this->db->get();

            if ($payment_query->num_rows() > 0) {
                $payment = $payment_query->row();
                $client['amt'] = floatval($payment->amt);
            } else {
                $client['amt'] = 0;
            }
        }

        $response = [
            'data' => $clients
        ];

        echo json_encode($response);
    }

    public function save_bulk_payments()
    {
        $date = $this->input->post('date');
        $payments = $this->input->post('payments');

        $success_count = 0;
        $error_count = 0;

        if ($payments && is_array($payments)) {
            foreach ($payments as $payment) {

                if (empty($payment['client_id']) || empty($payment['loan_id']) || empty($payment['amount'])) {
                    $error_count++;
                    continue;
                }

                $payment_data = array(
                    'loan_id' => $payment['loan_id'],
                    'payment_for' => $date,
                    'amt' => $payment['amount'],
                );

                $this->db->where('loan_id', $payment['loan_id']);
                $this->db->where('payment_for', $date);
                $existing = $this->db->get('tbl_payment')->row();

                if ($existing) {
                    $this->db->where('loan_id', $payment['loan_id']);
                    $this->db->where('payment_for', $date);

                    if ($this->db->update('tbl_payment', $payment_data)) {
                        $success_count++;
                    } else {
                        $error_count++;
                    }

                } else {
                    if ($this->db->insert('tbl_payment', $payment_data)) {
                        $success_count++;
                    } else {
                        $error_count++;
                    }
                }
            }
        }

        $response = array(
            'success' => true,
            'message' => "Successfully saved $success_count payment(s). " . ($error_count > 0 ? "$error_count payment(s) failed." : "")
        );

        echo json_encode($response);
    }

    public function add_variance()
    {
        $over = $this->input->post('over');
        $short = $this->input->post('short');
        $date = $this->input->post('date');

        $varianceData = [
            'over' => $over,
            'short' => $short,
            'date_added' => $date
        ];

        $inserted = $this->db->insert('tbl_variance', $varianceData);

        if ($inserted) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Variance inserted successfully.'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to insert variance.'
            ]);
        }
    }

    public function get_variance_data()
    {
        $start = $this->input->post('start');
        $length = $this->input->post('length');
        $searchValue = trim($this->input->post('search')['value']);
        $history = $this->input->post('history');

        $order = $this->input->post('order');
        $orderColumnIndex = isset($order[0]['column']) ? $order[0]['column'] : 0;
        $orderDir = isset($order[0]['dir']) ? $order[0]['dir'] : 'DESC';

        $columns = [
            0 => 'date_added',
            1 => 'over',
            2 => 'short'
        ];

        $orderColumn = $columns[$orderColumnIndex];

        // Base query for totals - escape reserved keyword 'over'
        $totalQuery = clone $this->db;
        $totalQuery->select('
        SUM(`over`) as total_over,
        SUM(short) as total_short
    ');
        $totalQuery->from('tbl_variance');

        if (!empty($searchValue)) {
            $totalQuery->group_start();
            $totalQuery->like('date_added', $searchValue);
            $totalQuery->or_like('`over`', $searchValue);  // Escape 'over' here too
            $totalQuery->or_like('short', $searchValue);
            $totalQuery->group_end();
        }

        $totals = $totalQuery->get()->row();
        $totalOver = $totals->total_over ?: 0;
        $totalShort = $totals->total_short ?: 0;

        // Main query for paginated data - escape 'over' in select and like
        $this->db->select('
            id,
            date_added,
            `over`,
            short
        ');

        $this->db->from('tbl_variance');

        if (!empty($searchValue)) {
            $this->db->group_start();
            $this->db->like('date_added', $searchValue);
            $this->db->or_like('`over`', $searchValue);  // Escape 'over' here
            $this->db->or_like('short', $searchValue);
            $this->db->group_end();
        }

        $this->db->order_by($orderColumn, $orderDir);

        $subQuery = clone $this->db;
        $recordsFiltered = $subQuery->get()->num_rows();

        $this->db->limit($length, $start);

        $query = $this->db->get();
        $data = $query->result_array();

        echo json_encode([
            "draw" => intval($this->input->post('draw')),
            "recordsTotal" => $recordsFiltered,
            "recordsFiltered" => $recordsFiltered,
            "data" => $data,
            "total_over" => $totalOver,
            "total_short" => $totalShort
        ]);
    }

    public function update_variance()
    {
        $id = $this->input->post('id');
        $date = $this->input->post('date');
        $over = $this->input->post('over');
        $short = $this->input->post('short');

        $data = [
            'date_added' => $date,
            'over' => $over,
            'short' => $short
        ];

        $this->db->where('id', $id);
        $result = $this->db->update('tbl_variance', $data);

        if ($result) {
            echo json_encode(['status' => 'success', 'message' => 'Variance record updated successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update variance record']);
        }
    }

    public function delete_variance()
    {
        $id = $this->input->post('id');

        $this->db->where('id', $id);
        $result = $this->db->delete('tbl_variance');

        if ($result) {
            echo json_encode(['status' => 'success', 'message' => 'Variance record deleted successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete variance record']);
        }
    }
    public function delete_loan_id()
    {
        $id = $this->input->post('id');

        $this->db->where('id', $id);
        $result = $this->db->delete('tbl_loan');

        if ($result) {
            echo json_encode(['status' => 'success', 'message' => 'Loan record deleted successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete loan record']);
        }
    }
}
