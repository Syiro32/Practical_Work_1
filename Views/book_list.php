<div class="card shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-primary fw-bold">Library Book Inventory</h5>
        <span class="badge bg-primary"><?php echo count($books); ?> Total Titles</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th scope="col" class="text-center">#</th>
                        <th scope="col">Book ID</th>
                        <th scope="col">Book Title</th>
                        <th scope="col">Category</th>
                        <th scope="col" class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($books)): ?>
                        <?php foreach ($books as $index => $book): ?>
                            <tr>
                                <td class="text-center"><?php echo $index + 1; ?></td>
                                <td><code><?php echo htmlspecialchars($book['id']); ?></code></td>
                                <td class="fw-semibold"><?php echo htmlspecialchars($book['title']); ?></td>
                                <td><?php echo htmlspecialchars($book['category']); ?></td>
                                <td class="text-center">
                                    <span class="badge <?php echo checkAvailability($book['status']); ?> px-3 py-2">
                                        <?php echo htmlspecialchars($book['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No books found in inventory.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>