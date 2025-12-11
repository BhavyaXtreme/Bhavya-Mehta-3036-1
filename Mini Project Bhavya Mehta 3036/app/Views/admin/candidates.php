<?php require __DIR__ . '/../partials/header.php'; ?>

<div class="container">
    <h2>👨‍💼 Manage Candidates</h2>

    <?php require __DIR__ . '/../partials/flash.php'; ?>

    <!-- Add New Candidate Form -->
    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
        <h3>➕ Add New Candidate</h3>
        <form method="POST" action="?route=admin/candidates/add">
            <div style="margin-bottom: 15px;">
                <label for="name" style="display: block; margin-bottom: 5px; font-weight: bold;">Candidate Name:</label>
                <input type="text" id="name" name="name" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            <div style="margin-bottom: 15px;">
                <label for="description" style="display: block; margin-bottom: 5px; font-weight: bold;">Description (Optional):</label>
                <textarea id="description" name="description" rows="3" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"></textarea>
            </div>
            <button type="submit" style="background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;">Add Candidate</button>
        </form>
    </div>

    <!-- Existing Candidates List -->
    <h3>📋 Current Candidates</h3>
    <?php if (empty($candidates)): ?>
        <p style="color: #6c757d; font-style: italic;">No candidates found. Add some using the form above.</p>
    <?php else: ?>
        <table style="width: 100%; border-collapse: collapse; background: white;">
            <thead>
                <tr style="background: #f8f9fa;">
                    <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">ID</th>
                    <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">Name</th>
                    <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">Description</th>
                    <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">Votes</th>
                    <th style="padding: 12px; text-align: center; border: 1px solid #ddd;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($candidates as $candidate): ?>
                    <tr style="border: 1px solid #ddd;">
                        <td style="padding: 12px; border: 1px solid #ddd;"><?= htmlspecialchars($candidate['id']) ?></td>
                        <td style="padding: 12px; border: 1px solid #ddd; font-weight: bold;"><?= htmlspecialchars($candidate['name']) ?></td>
                        <td style="padding: 12px; border: 1px solid #ddd;"><?= htmlspecialchars($candidate['description'] ?? 'No description') ?></td>
                        <td style="padding: 12px; border: 1px solid #ddd; text-align: center;">
                            <span style="background: #e9ecef; padding: 4px 8px; border-radius: 4px; font-weight: bold;">
                                <?= (int)$candidate['votes'] ?>
                            </span>
                        </td>
                        <td style="padding: 12px; border: 1px solid #ddd; text-align: center;">
                            <form method="POST" action="?route=admin/candidates/delete" style="display: inline;"
                                onsubmit="return confirm('Are you sure you want to delete this candidate? This will also remove all votes for them.')">
                                <input type="hidden" name="id" value="<?= $candidate['id'] ?>">
                                <button type="submit" style="background: #dc3545; color: white; padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px;">
                                    🗑️ Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <hr style="margin: 30px 0;">

    <div style="text-align: center;">
        <a href="?route=admin" style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">
            ← Back to Dashboard
        </a>
    </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>