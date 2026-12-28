<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
    $canDelete = session('role') !== 'staff';
    $roleOptions = [
        'staff' => 'Staff',
        'team_manager' => 'ผู้จัดการทีม',
        'manager_level_2' => 'ผู้จัดการทีม ระดับ 2',
        'coach' => 'ผู้ฝึกสอน',
        'amateur_athlete' => 'นักกีฬาทั่วไป',
        'pro_athlete' => 'นักกีฬาอาชีพ',
    ];
?>

<div class="admin-meta-menu mb-3">
    <a class="btn btn-default btn-sm" href="#people-list">ดูรายชื่อ</a>
    <a class="btn btn-primary btn-sm" href="#people-create">เพิ่มสมาชิก</a>
</div>

<div class="card card-box" id="people-create">
    <div class="card-head"><header>เพิ่มสมาชิกโดยผู้ดูแลระบบ</header></div>
    <div class="card-body">
        <form method="post" action="<?= site_url('adminz/people') ?>">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-3"><label>ชื่อจริง</label><input class="form-control" name="username" required></div>
                <div class="col-md-3"><label>อีเมล</label><input class="form-control" type="email" name="email" required></div>
                <div class="col-md-3"><label>รหัสผ่าน</label><input class="form-control" type="password" name="password" minlength="8" required></div>
                
                <?php if ($selectedRole === 'team_manager'): ?>
                    <input type='hidden' name='role' value='team_manager'>
                <?php else: ?>
                    <div class="col-md-3">
                        <label><?= $selectedRole === 'athletes' ? 'ระดับนักกีฬา' : 'Role' ?></label>
                        <select class="form-select" name="role">
                            <?php if ($selectedRole === 'athletes'): ?>
                                <option value="amateur_athlete">นักกีฬาทั่วไป</option>
                                <option value="pro_athlete">นักกีฬาอาชีพ</option>
                            <?php else: ?>
                                <?php foreach ($roleOptions as $value => $label): ?>
                                    <option value="<?= esc($value, 'attr') ?>" <?= ($selectedRole ?? '') === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                                <?php endforeach ?>
                            <?php endif; ?>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="col-md-3">
                    <label>ทีม</label>
                    <select class="form-select" name="team_id">
                        <option value="">ไม่สังกัดทีม</option>
                        <?php foreach ($teams as $team): ?><option value="<?= esc($team['teams_id']) ?>"><?= esc($team['teams_name']) ?></option><?php endforeach ?>
                    </select>
                </div>
                <div class="col-md-3"><label>ชื่อแสดงผล</label><input class="form-control" name="display_name"></div>
                <div class="col-md-3"><label>วันเกิด</label><input class="form-control" type="date" name="birth_date"></div>
                <div class="col-md-3"><label>ช่องทางติดต่อ</label><input class="form-control" name="contact_channel"></div>
            </div>
            <p class="admin-note">หมายเหตุ: Role ผู้จัดการทีมและผู้ฝึกสอนสร้างได้เฉพาะจากหน้านี้โดย admin เท่านั้น</p>
            <button class="btn btn-primary">เพิ่มสมาชิก</button>
        </form>
    </div>
</div>

<div class="card card-box" id="people-list">
    <div class="card-head"><header><?= esc($title) ?></header></div>
    <div class="card-body table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ชื่อ</th>
                    <th>อีเมล</th>
                    <th><?= $selectedRole === 'athletes' ? 'ระดับนักกีฬา' : 'Role' ?></th>
                    <th>ทีม</th>
                    <th>วันเกิด</th>
                    <th>ติดต่อ</th>
                    <th>การจัดการ</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><a href="<?= site_url('profiles/' . $item['id']) ?>"><?= esc($item['display_name'] ?: $item['username']) ?></a></td>
                    <td><?= esc($item['email']) ?></td>
                    <td><span class="badge badge-info"><?= esc($roleOptions[$item['role']] ?? $item['role']) ?></span></td>
                    <td><?= esc($item['team_name'] ?? '-') ?></td>
                    <td><?= esc($item['birth_date'] ?? '-') ?></td>
                    <td><?= esc($item['contact_channel'] ?? '-') ?></td>
                    <td>
                        <button class="btn btn-sm btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#person-edit-<?= esc($item['id'], 'attr') ?>">แก้ไข</button>
                        <?php if ($canDelete): ?>
                            <form class="d-inline" method="post" action="<?= site_url('adminz/people/' . $item['id']) ?>">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('ยืนยันการลบสมาชิก?')">ลบ</button>
                            </form>
                        <?php endif ?>
                    </td>
                </tr>
                <tr class="collapse" id="person-edit-<?= esc($item['id'], 'attr') ?>">
                    <td colspan="7">
                        <form method="post" action="<?= site_url('adminz/people/' . $item['id']) ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="_method" value="PUT">
                            <input type="hidden" name="selected_role" value="<?= esc($selectedRole ?? '', 'attr') ?>">
                            <div class="row">
                                <div class="col-md-3"><label>ชื่อจริง</label><input class="form-control" name="username" value="<?= esc($item['username'], 'attr') ?>" required></div>
                                <div class="col-md-3"><label>อีเมล</label><input class="form-control" type="email" name="email" value="<?= esc($item['email'], 'attr') ?>" required></div>
                                <div class="col-md-3"><label>รหัสผ่านใหม่</label><input class="form-control" type="password" name="password" minlength="8" placeholder="เว้นว่างถ้าไม่เปลี่ยน"></div>
                                
                                <?php if ($selectedRole === 'team_manager'): ?>
                                    <input type='hidden' name='role' value='team_manager'>
                                <?php else: ?>
                                    <div class="col-md-3">
                                        <label><?= $selectedRole === 'athletes' ? 'ระดับนักกีฬา' : 'Role' ?></label>
                                        <select class="form-select" name="role">
                                            <?php if ($selectedRole === 'athletes'): ?>
                                                <option value="amateur_athlete" <?= ($item['role'] ?? '') === 'amateur_athlete' ? 'selected' : '' ?>>นักกีฬาทั่วไป</option>
                                                <option value="pro_athlete" <?= ($item['role'] ?? '') === 'pro_athlete' ? 'selected' : '' ?>>นักกีฬาอาชีพ</option>
                                            <?php else: ?>
                                                <?php foreach ($roleOptions as $value => $label): ?>
                                                    <option value="<?= esc($value, 'attr') ?>" <?= ($item['role'] ?? '') === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                                                <?php endforeach ?>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                <?php endif; ?>

                                <div class="col-md-3">
                                    <label>ทีม</label>
                                    <select class="form-select" name="team_id">
                                        <option value="">ไม่สังกัดทีม</option>
                                        <?php foreach ($teams as $team): ?><option value="<?= esc($team['teams_id'], 'attr') ?>" <?= (string) ($item['team_id'] ?? '') === (string) $team['teams_id'] ? 'selected' : '' ?>><?= esc($team['teams_name']) ?></option><?php endforeach ?>
                                    </select>
                                </div>
                                <div class="col-md-3"><label>ชื่อแสดงผล</label><input class="form-control" name="display_name" value="<?= esc($item['display_name'] ?: $item['username'], 'attr') ?>"></div>
                                <div class="col-md-3"><label>วันเกิด</label><input class="form-control" type="date" name="birth_date" value="<?= esc($item['birth_date'] ?? '', 'attr') ?>"></div>
                                <div class="col-md-3"><label>ช่องทางติดต่อ</label><input class="form-control" name="contact_channel" value="<?= esc($item['contact_channel'] ?? '', 'attr') ?>"></div>
                                <div class="col-md-3">
                                    <label>สถานะ</label>
                                    <select class="form-select" name="status">
                                        <option value="active" <?= ($item['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                                        <option value="suspended" <?= ($item['status'] ?? '') === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                                    </select>
                                </div>
                            </div>
                            <div class="m-t-10">
                                <button class="btn btn-primary">บันทึกการแก้ไข</button>
                                <button class="btn btn-default" type="button" data-bs-toggle="collapse" data-bs-target="#person-edit-<?= esc($item['id'], 'attr') ?>">ยกเลิก</button>
                            </div>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
