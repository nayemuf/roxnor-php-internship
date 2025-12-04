<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Submission;
use App\Models\User; // To get list of users for filter

class ReportController extends Controller
{
    public function index()
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }

        $filters = [
            'start_date' => $_GET['start_date'] ?? '',
            'end_date' => $_GET['end_date'] ?? '',
            'user_id' => $_GET['user_id'] ?? ''
        ];

        $submissionModel = new Submission();
        $submissions = $submissionModel->getAll($filters);

        // Get all users for the dropdown
        // Assuming User model has a method to get all users or we add one.
        // For now, let's just fetch distinct entry_by from submissions or just leave it as text input or fetch all users.
        // Let's add getAll to User model quickly or just use raw query here for simplicity or add it to User model.
        // I'll add getAll to User model in a separate step or just do a quick query here if I had access to DB.
        // Better to add it to User model.

        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT id, name FROM users");
        $users = $stmt->fetchAll();

        $this->view('report/index', [
            'submissions' => $submissions,
            'filters' => $filters,
            'users' => $users
        ]);
    }
}
