<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $canDelete = session('role') !== 'staff'; ?>

<div class="admin-meta-menu mb-3">
    <a class="btn btn-default btn-sm" href="#schedule-list">ดูตารางแข่งขัน</a>
    <a class="btn btn-primary btn-sm" href="#schedule-create">เพิ่มตารางแข่งขัน</a>
</div>

<div class="card card-box mb-4">
    <div class="card-head"><header>จัดการสายการแข่งขันอัตโนมัติ (Bracket Generator)</header></div>
    <div class="card-body">
        <form method="post" action="<?= site_url('adminz/schedules/generate-bracket') ?>" class="row align-items-end g-2">
            <?= csrf_field() ?>
            <div class="col-md-5">
                <label>เลือกการแข่งขัน</label>
                <select class="form-select" name="tournament_id" required>
                    <option value="">-- เลือกการแข่งขัน --</option>
                    <?php foreach ($tournaments as $t): ?>
                        <option value="<?= esc($t['Tournament_id']) ?>"><?= esc($t['name']) ?> (ID: <?= esc($t['Tournament_id']) ?>)</option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-warning w-100" onclick="return confirm('การสร้างสายการแข่งขันใหม่ จะลบตารางการแข่งขันเดิมของรายการนี้ออกทั้งหมด ยืนยันหรือไม่?')"><i class="fa fa-sitemap"></i> สร้างสายการแข่งขัน</button>
            </div>
            <div class="col-md-3">
                <button type="button" class="btn btn-info w-100" onclick="const tid = this.form.tournament_id.value; if(tid) window.location='<?= site_url('adminz/schedules/bracket') ?>/'+tid; else alert('กรุณาเลือกการแข่งขันก่อน');"><i class="fa fa-eye"></i> ดูสายการแข่งขัน</button>
            </div>
        </form>
        <small class="text-muted mt-2 d-block">* ปัจจุบันรองรับการสร้างสายแบบ Single Elimination (แพ้คัดออก) เท่านั้น ทีมที่จะถูกนำมาสุ่มสายคือทีมที่สถานะ "อนุมัติแล้ว" (Approved)</small>
    </div>
</div>

<div class="card card-box" id="schedule-create">
    <div class="card-head"><header>เพิ่มตารางแข่งขัน</header></div>
    <div class="card-body">
        <form method="post" action="<?= site_url('adminz/schedules') ?>">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-3"><label>การแข่งขัน</label><select class="form-select" name="tournament_id"><?php foreach ($tournaments as $t): ?><option value="<?= esc($t['Tournament_id']) ?>"><?= esc($t['name']) ?></option><?php endforeach ?></select></div>
                <div class="col-md-2"><label>รอบ</label><input class="form-control" name="round_name"></div>
                <div class="col-md-2"><label>Match No.</label><input class="form-control" name="match_no"></div>
                <div class="col-md-2"><label>ทีม A</label><select class="form-select" name="team_a_id"><option value="">ทีม A</option><?php foreach ($teams as $team): ?><option value="<?= esc($team['teams_id']) ?>"><?= esc($team['teams_name']) ?></option><?php endforeach ?></select></div>
                <div class="col-md-2"><label>ทีม B</label><select class="form-select" name="team_b_id"><option value="">ทีม B</option><?php foreach ($teams as $team): ?><option value="<?= esc($team['teams_id']) ?>"><?= esc($team['teams_name']) ?></option><?php endforeach ?></select></div>
                <div class="col-md-3"><label>เวลาแข่งขัน</label><input class="form-control" type="datetime-local" name="scheduled_at"></div>
                <div class="col-md-3"><label>สถานที่</label><input class="form-control" name="venue"></div>
            </div>
            <button class="btn btn-primary">เพิ่มตาราง</button>
        </form>
    </div>
</div>

<div class="card card-box" id="schedule-list">
    <div class="card-head"><header>ตารางแข่งขัน</header></div>
    <div class="card-body table-responsive">
        <table class="table table-hover">
            <thead><tr><th>การแข่งขัน</th><th>รอบ</th><th>คู่</th><th>เวลา</th><th>ผล</th><th>สถานะ</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= esc($item['tournament_name']) ?></td>
                    <td><?= esc($item['round_name'] ?: '-') ?></td>
                    <td><?= esc(($item['team_a'] ?? '-') . ' vs ' . ($item['team_b'] ?? '-')) ?></td>
                    <td><?= esc($item['scheduled_at'] ?: '-') ?></td>
                    <td><?= esc(($item['score_a'] ?? '-') . ' : ' . ($item['score_b'] ?? '-')) ?></td>
                    <td><span class="badge badge-secondary"><?= esc($item['status']) ?></span></td>
                    <td>
                        <?php if ($canDelete): ?>
                            <form method="post" action="<?= site_url('adminz/schedules/' . $item['id']) ?>">
                                <?= csrf_field() ?><input type="hidden" name="_method" value="DELETE">
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('ยืนยันการลบตาราง?')">ลบ</button>
                            </form>
                        <?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
