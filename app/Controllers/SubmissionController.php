<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Submission;

class SubmissionController extends Controller
{
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
        $this->view('submission/form');
    }

    public function store()
    {
        if (!isset($_SESSION['user_id'])) {
            $this->json(['success' => false, 'message' => 'Unauthorized']);
        }

        // Check cookie for 24h limit
        if (isset($_COOKIE['submission_limit'])) {
            $this->json(['success' => false, 'message' => 'You can only submit once every 24 hours.']);
        }

        $amount = $_POST['amount'] ?? '';
        $buyer = $_POST['buyer'] ?? '';
        $receipt_id = $_POST['receipt_id'] ?? '';
        $items = $_POST['items'] ?? [];
        $buyer_email = $_POST['buyer_email'] ?? '';
        $note = $_POST['note'] ?? '';
        $city = $_POST['city'] ?? '';
        $phone = $_POST['phone'] ?? '';

        $errors = [];

        // Backend Validation
        if (!is_numeric($amount)) {
            $errors['amount'] = 'Amount must be a number';
        }

        if (!preg_match('/^[a-zA-Z0-9 ]{1,20}$/', $buyer)) {
            $errors['buyer'] = 'Buyer must be text, spaces, numbers, max 20 chars';
        }

        if (!preg_match('/^[a-zA-Z]+$/', $receipt_id)) {
            $errors['receipt_id'] = 'Receipt ID must be text only (letters)';
        }

        // Items validation
        $itemsString = '';
        if (is_array($items) && count($items) > 0) {
            foreach ($items as $index => $item) {
                if (!preg_match('/^[a-zA-Z ]+$/', $item)) {
                    $errors['items'] = 'All items must be text only';
                    break;
                }
            }
            $itemsString = implode(', ', $items);
        } else {
            $errors['items'] = 'At least one item is required';
        }

        if (!filter_var($buyer_email, FILTER_VALIDATE_EMAIL)) {
            $errors['buyer_email'] = 'Invalid email address';
        }

        if (str_word_count($note) > 30) {
            $errors['note'] = 'Note must not exceed 30 words';
        }

        if (!preg_match('/^[a-zA-Z ]+$/', $city)) {
            $errors['city'] = 'City must be text and spaces only';
        }

        if (!is_numeric($phone)) {
            $errors['phone'] = 'Phone must be numbers only';
        }

        if (!empty($errors)) {
            $this->json(['success' => false, 'errors' => $errors]);
        }

        // Process Data
        $buyer_ip = $_SERVER['REMOTE_ADDR'];
        $salt = 'somesaltstring';
        $hash_key = hash('sha512', $receipt_id . $salt);

        $timezone = new \DateTimeZone('Asia/Dhaka');
        $entry_at = new \DateTime('now', $timezone);
        $entry_at_str = $entry_at->format('Y-m-d H:i:s');

        $data = [
            ':amount' => $amount,
            ':buyer' => $buyer,
            ':receipt_id' => $receipt_id,
            ':items' => $itemsString,
            ':buyer_email' => $buyer_email,
            ':buyer_ip' => $buyer_ip,
            ':note' => $note,
            ':city' => $city,
            ':phone' => $phone,
            ':hash_key' => $hash_key,
            ':entry_at' => $entry_at_str,
            ':entry_by' => $_SESSION['user_id']
        ];

        $submissionModel = new Submission();
        try {
            if ($submissionModel->create($data)) {
                setcookie('submission_limit', '1', time() + 86400, "/");
                $this->json(['success' => true, 'message' => 'Submission successful']);
            } else {
                $this->json(['success' => false, 'message' => 'Database error']);
            }
        } catch (\Exception $e) {
            $this->json(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }
}
