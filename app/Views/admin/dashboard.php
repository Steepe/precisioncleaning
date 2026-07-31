<?php /** @var array $stats */ ?>
<div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-4 gap-3">
    <div>
        <p class="text-uppercase text-primary fw-bold small mb-2">Dashboard</p>
        <h1 class="h2 mb-0">Content overview</h1>
    </div>
    <a class="btn btn-primary" href="<?= site_url('admin/pages') ?>">Manage pages</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Pages</div>
                <div class="display-6 fw-bold"><?= esc($stats['pages']) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Services</div>
                <div class="display-6 fw-bold"><?= esc($stats['services']) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Media</div>
                <div class="display-6 fw-bold"><?= esc($stats['media']) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Inbox</div>
                <div class="display-6 fw-bold"><?= esc($stats['quotes'] + $stats['enquiries']) ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <strong>Recent quote requests</strong>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                    <tr>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($quotes as $quote): ?>
                        <tr>
                            <td><?= esc($quote['name']) ?></td>
                            <td><?= esc($quote['status']) ?></td>
                            <td><?= esc($quote['created_at'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <strong>Recent contact enquiries</strong>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                    <tr>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($enquiries as $enquiry): ?>
                        <tr>
                            <td><?= esc($enquiry['name']) ?></td>
                            <td><?= esc($enquiry['status']) ?></td>
                            <td><?= esc($enquiry['created_at'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
