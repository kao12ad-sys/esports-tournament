<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
    $icons = [
        'การแข่งขันทั้งหมด' => 'fas fa-award',
        'ทีมทั้งหมด' => 'fas fa-users',
        'สมาชิกทั้งหมด' => 'fas fa-user-circle',
        'ผู้สมัครแข่งขัน' => 'fas fa-clipboard-list',
        'ตารางแข่งขัน' => 'fas fa-calendar-alt',
        'รออนุมัติ' => 'fas fa-clock',
    ];
    $colors = ['bg-primary', 'bg-success', 'bg-purple', 'bg-warning', 'bg-danger', 'bg-info'];
    $i = 0;
    $links = [
        'การแข่งขันทั้งหมด' => 'adminz/tournaments',
        'ทีมทั้งหมด' => 'adminz/teams',
        'สมาชิกทั้งหมด' => 'adminz/people',
        'ผู้สมัครแข่งขัน' => 'adminz/registrations',
        'ตารางแข่งขัน' => 'adminz/schedules',
        'รออนุมัติ' => 'adminz/registrations',
    ];
?>
<div class="row">
    <?php foreach ($counts as $label => $total): ?>
        <div class="col-xl-2 col-md-4 col-6 ui-half">
            <a class="stat-card <?= esc($colors[$i % count($colors)]) ?>" href="<?= site_url($links[$label] ?? 'adminz') ?>">
                <i class="<?= esc($icons[$label] ?? 'fas fa-chart-bar') ?> stat-icon"></i>
                <div class="stat-value"><?= esc($total) ?></div>
                <div class="stat-label"><?= esc($label) ?></div>
            </a>
        </div>
        <?php $i++; ?>
    <?php endforeach ?>
</div>

<div class="row">
    <div class="col-lg-6 col-md-12 d-flex">
        <div class="card card-box w-100">
            <div class="card-head">
                <header>การแข่งขันล่าสุด</header>
                <div class="pull-right">
                    <a class="btn btn-primary btn-xs" href="<?= site_url('adminz/tournaments/new') ?>">+ เพิ่มใหม่</a>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ชื่อการแข่งขัน</th>
                            <th>เกม</th>
                            <th>ประเภท</th>
                            <th>สถานะ</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($tournaments as $item): ?>
                        <tr>
                            <td><strong><?= esc($item['name']) ?></strong></td>
                            <td><?= esc($item['game_name']) ?></td>
                            <td><span class="badge badge-outline-primary"><?= esc($item['competition_type'] === 'team' ? 'ทีม' : 'เดี่ยว') ?></span></td>
                            <td>
                                <?php if ($item['status'] === 'open'): ?>
                                    <span class="badge badge-success">เปิดรับสมัคร</span>
                                <?php elseif ($item['status'] === 'closed'): ?>
                                    <span class="badge badge-danger">ปิดรับสมัคร</span>
                                <?php else: ?>
                                    <span class="badge badge-info"><?= esc(ui_label($item['status'])) ?></span>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6 col-md-12 d-flex">
        <div class="card card-box w-100">
            <div class="card-head">
                <header>ผู้สมัครล่าสุด</header>
                <div class="pull-right">
                    <a class="btn btn-default btn-xs" href="<?= site_url('adminz/registrations') ?>">ดูทั้งหมด</a>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>การแข่งขัน</th>
                            <th>ทีม/ผู้สมัคร</th>
                            <th>สถานะ</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($registrations as $item): ?>
                        <tr>
                            <td><?= esc($item['tournament_name']) ?></td>
                            <td><?= esc(($item['player_name'] ?? null) ?: ($item['team_name'] ?? '-')) ?></td>
                            <td>
                                <?php if ($item['status'] === 'approved'): ?>
                                    <span class="badge badge-success">อนุมัติแล้ว</span>
                                <?php elseif ($item['status'] === 'pending'): ?>
                                    <span class="badge badge-warning">รอตรวจสอบ</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">ปฏิเสธ</span>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card card-box">
            <div class="card-head">
                <header>ตารางแข่งขันถัดไป</header>
                <div class="pull-right">
                    <a class="btn btn-primary btn-xs" href="<?= site_url('adminz/schedules') ?>">จัดการตาราง</a>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>การแข่งขัน</th>
                            <th>รอบ</th>
                            <th>คู่แข่งขัน</th>
                            <th>เวลา</th>
                            <th>สถานที่</th>
                            <th>สถานะ</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($schedules as $item): ?>
                        <tr>
                            <td><?= esc($item['tournament_name']) ?></td>
                            <td><?= esc($item['round_name'] ?: '-') ?></td>
                            <td class="text-center">
                                <span class="badge badge-info"><?= esc($item['team_a'] ?? '-') ?></span>
                                <span class="m-x-10">VS</span>
                                <span class="badge badge-info"><?= esc($item['team_b'] ?? '-') ?></span>
                            </td>
                            <td><i class="far fa-clock m-r-5"></i><?= esc(ui_datetime($item['scheduled_at'])) ?></td>
                            <td><i class="fas fa-map-marker-alt m-r-5"></i><?= esc($item['venue'] ?: '-') ?></td>
                            <td>
                                <span class="badge badge-outline-secondary"><?= esc(ui_label($item['status'])) ?></span>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
