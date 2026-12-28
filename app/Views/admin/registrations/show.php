<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">รายละเอียดการสมัคร</h3>
    <a href="<?= site_url('adminz/registrations') ?>" class="btn btn-secondary btn-sm"><i class="fa fa-arrow-left"></i> กลับ</a>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fa fa-trophy"></i> ข้อมูลการแข่งขัน</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0">
                    <tr><td width="35%" class="text-muted">ชื่อการแข่งขัน</td><td><strong><?= esc($registration['tournament_name']) ?></strong></td></tr>
                    <tr><td class="text-muted">เกม</td><td><?= esc($registration['game_name'] ?: '-') ?></td></tr>
                    <tr><td class="text-muted">สถานะการสมัคร</td>
                        <td>
                            <?php if ($registration['status'] === 'approved'): ?>
                                <span class="badge badge-success">อนุมัติแล้ว</span>
                            <?php elseif ($registration['status'] === 'pending'): ?>
                                <span class="badge badge-warning text-dark">รอตรวจสอบ</span>
                            <?php elseif ($registration['status'] === 'rejected'): ?>
                                <span class="badge badge-danger">ปฏิเสธ</span>
                            <?php else: ?>
                                <span class="badge badge-secondary"><?= esc($registration['status']) ?></span>
                            <?php endif ?>
                        </td>
                    </tr>
                    <tr><td class="text-muted">วันที่สมัคร</td><td><?= date('d/m/Y H:i', strtotime($registration['created_at'])) ?></td></tr>
                </table>
            </div>
        </div>
    </div>

    <?php if ($team): ?>
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fa fa-users"></i> ข้อมูลทีม</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0">
                    <tr><td width="35%" class="text-muted">ชื่อทีม</td><td><strong><?= esc($team['teams_name']) ?></strong></td></tr>
                    <tr><td class="text-muted">ตัวย่อทีม</td><td><?= esc($team['teams_tag'] ?: '-') ?></td></tr>
                    <tr><td class="text-muted">ระดับทีม</td>
                        <td>
                            <?php 
                                $levels = [1 => 'Rookie', 2 => 'Amateur', 3 => 'Semi-Pro', 4 => 'Pro-Player'];
                                echo esc($levels[$team['ref_level_id'] ?? 1] ?? 'Rookie');
                            ?>
                        </td>
                    </tr>
                    <tr><td class="text-muted">ช่องทางติดต่อ</td><td><?= esc($team['contact_channel'] ?: '-') ?></td></tr>
                    <tr><td class="text-muted">ผู้จัดการทีม</td><td><?= esc($manager['username'] ?? '-') ?> <?= isset($manager['email']) ? '('.esc($manager['email']).')' : '' ?></td></tr>
                </table>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fa fa-user"></i> ข้อมูลผู้สมัคร (ประเภทเดี่ยว)</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0">
                    <tr><td width="35%" class="text-muted">ชื่อผู้สมัคร</td><td><?php if ($registration['user_id']): ?><a href="<?= site_url('profiles/' . $registration['user_id']) ?>"><strong><?= esc($registration['player_name']) ?></strong></a><?php else: ?>-<?php endif ?></td></tr>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="fa fa-list"></i> รายชื่อที่ส่งแข่งขัน</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>ตำแหน่ง</th>
                    <th>ชื่อผู้ใช้</th>
                    <th>อีเมล</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($players)): ?>
                    <tr><td colspan="3" class="text-center py-3">ไม่มีข้อมูลรายชื่อ</td></tr>
                <?php else: ?>
                    <?php 
                        $typeMap = [
                            'active' => '<span class="badge badge-primary">ตัวจริง</span>',
                            'substitute' => '<span class="badge badge-secondary">ตัวสำรอง</span>',
                            'coach' => '<span class="badge badge-info text-dark">ผู้ฝึกสอน (Coach)</span>',
                        ];
                    ?>
                    <?php foreach ($players as $p): ?>
                        <tr>
                            <td><?= $p['is_substitute'] == 0 ? 'ตัวจริง' : 'ตัวสำรอง' ?></td>
                            <td><a href="<?= site_url('profiles/' . $p['athlete_id']) ?>" title="ดูโปรไฟล์"><strong><?= esc($p['username']) ?></strong> <i class="fa fa-up-right-from-square"></i></a></td>
                            <td><?= esc($p['email']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
