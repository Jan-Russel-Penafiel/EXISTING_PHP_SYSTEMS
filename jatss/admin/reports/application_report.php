<table class="report-table">
    <thead>
        <tr>
            <th>Application ID</th>
            <th>Applicant</th>
            <th>Job Title</th>
            <th>Status</th>
            <th>Interviews</th>
            <th>Applied Date</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($report_data as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['application_id']); ?></td>
                <td><?php echo htmlspecialchars($row['applicant_name']); ?></td>
                <td><?php echo htmlspecialchars($row['job_title']); ?></td>
                <td><?php echo htmlspecialchars($row['status']); ?></td>
                <td><?php echo htmlspecialchars($row['interview_count']); ?></td>
                <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($report_data)): ?>
            <tr>
                <td colspan="6" class="no-data">No application records found for the selected period.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table> 