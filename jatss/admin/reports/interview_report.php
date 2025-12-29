<table class="report-table">
    <thead>
        <tr>
            <th>Interview ID</th>
            <th>Applicant</th>
            <th>Job Title</th>
            <th>Interviewer</th>
            <th>Schedule Date</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($report_data as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['interview_id']); ?></td>
                <td><?php echo htmlspecialchars($row['applicant_name']); ?></td>
                <td><?php echo htmlspecialchars($row['job_title']); ?></td>
                <td><?php echo htmlspecialchars($row['interviewer_name'] ?? 'Not Assigned'); ?></td>
                <td><?php echo date('M d, Y h:i A', strtotime($row['schedule_date'])); ?></td>
                <td><?php echo htmlspecialchars($row['status']); ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($report_data)): ?>
            <tr>
                <td colspan="6" class="no-data">No interview records found for the selected period.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table> 