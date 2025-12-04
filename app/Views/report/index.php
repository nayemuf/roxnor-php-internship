<?php ob_start(); ?>

<div class="card">
    <h2>Submission Report</h2>

    <form method="GET" action="/reports" class="filter-form">
        <div class="form-group">
            <label>Start Date</label>
            <input type="date" name="start_date" value="<?php echo htmlspecialchars($filters['start_date']); ?>">
        </div>
        <div class="form-group">
            <label>End Date</label>
            <input type="date" name="end_date" value="<?php echo htmlspecialchars($filters['end_date']); ?>">
        </div>
        <div class="form-group">
            <label>User</label>
            <select name="user_id">
                <option value="">All Users</option>
                <?php foreach ($users as $user): ?>
                    <option value="<?php echo $user['id']; ?>" <?php echo $filters['user_id'] == $user['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($user['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group" style="display: flex; align-items: flex-end;">
            <button type="submit" class="btn-secondary">Filter</button>
        </div>
    </form>

    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Buyer</th>
                    <th>Amount</th>
                    <th>Items</th>
                    <th>Entry At</th>
                    <th>Entry By</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($submissions)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 2rem;">No submissions found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($submissions as $submission): ?>
                        <tr>
                            <td><?php echo $submission['id']; ?></td>
                            <td><?php echo htmlspecialchars($submission['buyer']); ?></td>
                            <td><?php echo htmlspecialchars($submission['amount']); ?></td>
                            <td><?php echo htmlspecialchars($submission['items']); ?></td>
                            <td><?php echo htmlspecialchars($submission['entry_at']); ?></td>
                            <td><?php echo htmlspecialchars($submission['entry_by_name']); ?></td>
                            <td><?php echo htmlspecialchars($submission['buyer_ip']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
    .filter-form {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        background: var(--bg-color);
        padding: 1.5rem;
        border-radius: 0.5rem;
        margin-bottom: 2rem;
        align-items: end;
    }

    .filter-form .form-group {
        margin-bottom: 0;
    }
</style>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>