<?= $this->extend('layouts/member') ?>
<?= $this->section('content') ?>
<?php
    $canEdit = session('role') === 'team_manager';
    $team = $team ?? ['name' => '', 'tag' => '', 'description' => '', 'contact_channel' => ''];
    $roleLabels = [
        'team_manager' => 'ผู้จัดการทีม',
        'coach' => 'ผู้ฝึกสอน',
        'amateur_athlete' => 'นักกีฬาทั่วไป',
        'pro_athlete' => 'นักกีฬาอาชีพ',
    ];
?>

<div class="row">
    <div class="col-lg-8">
        <form class="member-card" method="post" action="<?= site_url('member/team') ?>">
            <?= csrf_field() ?>
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="member-label">Team Management</div>
                    <h4><?= $canEdit ? 'จัดการข้อมูลทีม' : 'ข้อมูลทีม' ?></h4>
                </div>
                <span class="status-pill"><?= $canEdit ? 'แก้ไขได้' : 'อ่านอย่างเดียว' ?></span>
            </div>

            <?php if (! $canEdit && empty($team['teams_name'])): ?>
                <div class="empty-state">คุณยังไม่มีทีม กรุณาติดต่อ admin หรือผู้จัดการทีมเพื่อกำหนดทีม</div>
            <?php endif ?>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="member-label">ชื่อทีม</div>
                    <input class="form-control" name="teams_name" value="<?= esc(old('teams_name', $team['teams_name'] ?? '')) ?>" <?= $canEdit ? '' : 'readonly' ?> required>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="member-label">ตัวย่อทีม</div>
                    <input class="form-control" name="teams_tag" value="<?= esc(old('teams_tag', $team['teams_tag'] ?? '')) ?>" <?= $canEdit ? '' : 'readonly' ?> maxlength="30">
                </div>
                <div class="col-md-3 mb-3">
                    <div class="member-label">ระดับทีม</div>
                    <?php 
                        $levels = [1 => 'Rookie', 2 => 'Amateur', 3 => 'Semi-Pro', 4 => 'Pro-Player'];
                        $levelName = isset($team['ref_level_id']) ? ($levels[$team['ref_level_id']] ?? 'Rookie') : 'Rookie';
                    ?>
                    <input class="form-control" value="<?= esc($levelName) ?>" readonly>
                </div>
                <div class="col-md-12 mb-3">
                    <div class="member-label">คำอธิบาย</div>
                    <textarea class="form-control" name="teams_description" rows="5" <?= $canEdit ? '' : 'readonly' ?>><?= esc(old('teams_description', $team['teams_description'] ?? '')) ?></textarea>
                </div>
                <div class="col-md-12 mb-3">
                    <div class="member-label">ช่องทางติดต่อทีม</div>
                    <input class="form-control" name="contact_channel" value="<?= esc(old('contact_channel', $team['contact_channel'] ?? '')) ?>" <?= $canEdit ? '' : 'readonly' ?> maxlength="190">
                </div>
            </div>

            <?php if ($canEdit): ?>
                <button class="btn default-btn" type="submit"><i class="fa fa-save"></i> บันทึกข้อมูลทีม</button>
            <?php endif ?>
        </form>
    </div>
    <div class="col-lg-4">
        <div class="member-card">
            <h5>สิทธิ์ผู้จัดการทีม</h5>
            <p class="text-muted mb-3">บัญชี role `team_manager` สามารถสร้างทีมเมื่อยังไม่มีทีม และแก้ไขชื่อทีม ตัวย่อ คำอธิบาย และช่องทางติดต่อทีมได้</p>
            <div class="member-label">บัญชีตัวอย่าง</div>
            <strong>manager@example.test</strong>
            <p class="text-muted mb-0">Password@123</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="member-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">รายชื่อสมาชิกทีม</h5>
            </div>
            
            <?php if ($canEdit && !empty($team['teams_id'])): ?>
                <div class="mb-4">
                    <form class="d-flex gap-2" method="get" action="<?= site_url('member/team') ?>">
                        <input type="text" name="search_user" class="form-control form-control-sm" placeholder="ค้นหา Username หรือ Email ของนักกีฬา..." value="<?= esc($searchQuery ?? '') ?>">
                        <button type="submit" class="btn btn-secondary btn-sm text-nowrap"><i class="fa fa-search"></i> ค้นหา</button>
                    </form>
                    
                    <?php if (($searchQuery ?? '') !== ''): ?>
                        <div class="mt-3 p-3 border rounded">
                            <h6 class="mb-2">ผลการค้นหา "<?= esc($searchQuery) ?>"</h6>
                            <?php if (empty($searchResults)): ?>
                                <div class="text-muted small">ไม่พบผู้ใช้งาน หรือผู้ใช้นี้มีทีมอยู่แล้ว</div>
                            <?php else: ?>
                                <ul class="list-group list-group-flush mb-0">
                                    <?php foreach ($searchResults as $am): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-0 border-bottom">
                                            <div>
                                                <strong><?= esc($am['username']) ?></strong>
                                                <span class="text-muted small ms-2">(<?= esc($roleLabels[$am['role']] ?? $am['role']) ?>)</span>
                                            </div>
                                            <form method="post" action="<?= site_url('member/team/add-member') ?>" class="m-0 p-0">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="user_id" value="<?= esc($am['id']) ?>">
                                                <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> เพิ่มเข้าทีม</button>
                                            </form>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                            <a href="<?= site_url('member/team') ?>" class="btn btn-link btn-sm mt-2 px-0 text-decoration-none">ล้างการค้นหา</a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table member-table">
                    <thead><tr><th>ชื่อผู้ใช้</th><th>บทบาท</th><th>สถานะ</th><th></th></tr></thead>
                    <tbody>
                    <?php if ($members === []): ?>
                        <tr><td colspan="3"><div class="empty-state">ยังไม่มีสมาชิกทีม</div></td></tr>
                    <?php endif ?>
                    <?php foreach ($members as $member): ?>
                        <tr>
                            <td><?= esc($member['username']) ?></td>
                            <td><?= esc($roleLabels[$member['role']] ?? $member['role']) ?></td>
                            <td><span class="status-pill"><?= esc($member['status']) ?></span></td>
                            <td class="text-end text-nowrap">
                                <a href="<?= site_url('profiles/' . $member['id']) ?>" class="btn btn-light btn-sm">
                                    <i class="fa fa-eye"></i> โปรไฟล์
                                </a>
                                <?php if ($canEdit && $member['id'] != session('user_id')): ?>
                                    <form class="d-inline" method="post" action="<?= site_url('member/team/remove-member/' . $member['id']) ?>">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('ยืนยันนำ <?= esc($member['username']) ?> ออกจากทีม?');" title="นำออกจากทีม"><i class="fa fa-times"></i></button>
                                    </form>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="member-card">
            <h5>ประวัติการย้ายทีม</h5>
            <div class="table-responsive">
                <table class="table member-table">
                    <thead><tr><th>สมาชิก</th><th>ทีม</th><th>ช่วงเวลา</th></tr></thead>
                    <tbody>
                    <?php if ($histories === []): ?>
                        <tr><td colspan="3"><div class="empty-state">ยังไม่มีประวัติทีม</div></td></tr>
                    <?php endif ?>
                    <?php foreach ($histories as $history): 
                        if (!$history['joined_at']) continue;
                        
                        $joined = new \DateTime($history['joined_at']);
                        $left = $history['left_at'] ? new \DateTime($history['left_at']) : new \DateTime();
                        $diff = $joined->diff($left);
                        
                        $duration = [];
                        if ($diff->y > 0) $duration[] = $diff->y . ' ปี';
                        if ($diff->m > 0) $duration[] = $diff->m . ' เดือน';
                        if ($diff->d > 0) $duration[] = $diff->d . ' วัน';
                        
                        if (empty($duration)) {
                            $durationStr = 'วันเดียวกัน';
                        } else {
                            $durationStr = implode(' ', $duration);
                        }
                    ?>
                        <tr>
                            <td>
                                <strong><?= esc($history['username']) ?></strong>
                                <?php if ($history['note']): ?>
                                    <div class="text-muted" style="font-size:11px;"><?= esc($history['note']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?= esc($history['team_name']) ?></td>
                            <td>
                                <div><?= esc($history['joined_at']) ?> - <?= esc($history['left_at'] ?? 'ปัจจุบัน') ?></div>
                                <div class="text-muted" style="font-size:11px;">(อยู่ร่วมทีม <?= esc($durationStr) ?>)</div>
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
