<?php require __DIR__ . '/../partials/header.php'; ?>

<div class="container">
    <h2>🧑‍💼 Admin Dashboard — Vote Summary</h2>

    <?php require __DIR__ . '/../partials/flash.php'; ?>

    <?php if (empty($counts)): ?>
        <p>No candidates found. Please add some from the <a href="?route=admin/candidates">candidate management</a> page.</p>
    <?php else: ?>
        <table style="width: 100%; border-collapse: collapse; background: white; margin-bottom: 20px;">
            <thead>
                <tr style="background: #f8f9fa;">
                    <th style="padding: 12px; text-align: left; border: 1px solid #ddd;">Candidate</th>
                    <th style="padding: 12px; text-align: center; border: 1px solid #ddd;">Votes</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($counts as $c): ?>
                    <?php
                    // Highlight winner rows
                    $isWinner = ((int)$c['votes'] === (int)$winners[array_key_first($winners)]['votes']);
                    ?>
                    <tr <?= $isWinner ? 'style="background:#e9ffe9;font-weight:bold; border: 2px solid #28a745;"' : 'style="border: 1px solid #ddd;"' ?>>
                        <td style="padding: 12px; border: 1px solid #ddd;">
                            <?= htmlspecialchars($c['name']) ?>
                            <?= $isWinner ? ' 🏆' : '' ?>
                        </td>
                        <td style="padding: 12px; border: 1px solid #ddd; text-align: center;">
                            <span style="background: <?= $isWinner ? '#28a745' : '#6c757d' ?>; color: white; padding: 6px 12px; border-radius: 20px; font-weight: bold;">
                                <?= (int)$c['votes'] ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-top: 20px;">
            <h3>🏆 Current Winner(s):</h3>
            <ul style="list-style: none; padding: 0;">
                <?php foreach ($winners as $w): ?>
                    <li style="background: #e9ffe9; padding: 10px; margin: 5px 0; border-radius: 5px; border-left: 4px solid #28a745;">
                        <strong><?= htmlspecialchars($w['name']) ?></strong> — <?= (int)$w['votes'] ?> votes
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <hr style="margin: 30px 0;">

    <!-- Admin Actions -->
    <div style="display: flex; gap: 15px; flex-wrap: wrap; justify-content: center;">
        <a href="?route=admin/candidates" style="background: #007bff; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; display: inline-block; font-weight: bold;">
            ➕ Manage Candidates
        </a>

        <form method="POST" action="?route=admin/votes/reset" style="display: inline;"
            onsubmit="return confirm('⚠️ Are you sure you want to reset ALL votes?\n\nThis will:\n• Delete all existing votes\n• Set all candidate vote counts to 0\n• Allow students to vote again\n\nThis action cannot be undone!')">
            <button type="submit" style="background: #dc3545; color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold;">
                🔄 Reset All Votes
            </button>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>