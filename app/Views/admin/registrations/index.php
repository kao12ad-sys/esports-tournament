<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="card card-box">
    <div class="card-head"><header>จัดการข้อมูลผู้สมัครแข่งขัน</header></div>
    <div class="card-body table-responsive">
        <p class="ui-hint">ใบสมัครที่รอตรวจสอบกดอนุมัติได้ทันที กดชื่อผู้สมัครเพื่อดูรายชื่อผู้เล่นก่อน</p>
        <table class="table table-hover table-checkable">
            <thead>
                <tr>
                    <th>ชื่อการแข่งขัน</th>
                    <th>เกม</th>
                    <th>ทีม / ผู้สมัคร</th>
                    <th>สถานะ</th>
                    <th>ตัดสินใจ</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><strong><?= esc($item['tournament_name']) ?></strong></td>
                    <td><?= esc($item['game_name'] ?: '-') ?></td>
                    <td>
                        <a href="<?= site_url('adminz/registrations/' . $item['registrations_id']) ?>" class="text-decoration-none">
                            <i class="fa fa-eye"></i> <?= esc(($item['player_name'] ?? null) ?: ($item['team_name'] ?? '-')) ?>
                        </a>
                    </td>
                    <td>
                        <?php if ($item['status'] === 'approved'): ?>
                            <span class="badge badge-success">อนุมัติแล้ว</span>
                        <?php elseif ($item['status'] === 'pending'): ?>
                            <span class="badge badge-warning">รอตรวจสอบ</span>
                        <?php elseif ($item['status'] === 'rejected'): ?>
                            <span class="badge badge-danger">ปฏิเสธ</span>
                        <?php else: ?>
                            <span class="badge badge-secondary"><?= esc($item['status']) ?></span>
                        <?php endif ?>
                    </td>
                    <td>
                        <?php
                            $actions = match ($item['status']) {
                                'pending'  => [['approved', 'อนุมัติ', 'btn-success', 'fa-check'], ['rejected', 'ไม่อนุมัติ', 'btn-outline-danger', 'fa-xmark']],
                                'approved' => [['pending', 'ยกเลิกการอนุมัติ', 'btn-outline-secondary', 'fa-rotate-left']],
                                default    => [['pending', 'นำกลับมาตรวจ', 'btn-outline-secondary', 'fa-rotate-left']],
                            };
                        ?>
                        <div class="ui-actions">
                            <?php foreach ($actions as [$value, $label, $class, $icon]): ?>
                                <form method="post" action="<?= site_url('adminz/registrations/' . $item['registrations_id']) ?>">
                                    <?= csrf_field() ?><input type="hidden" name="_method" value="PUT">
                                    <input type="hidden" name="status" value="<?= $value ?>">
                                    <button class="btn btn-sm <?= $class ?>"<?= $value === 'approved' ? '' : ' onclick="return confirm(\'ยืนยัน' . $label . '?\')"' ?>><i class="fa <?= $icon ?>"></i> <?= $label ?></button>
                                </form>
                            <?php endforeach ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
