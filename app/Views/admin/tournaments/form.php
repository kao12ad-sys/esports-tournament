<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $isEdit = ! empty($item['Tournament_id']); ?>
<div class="card card-box">
    <div class="card-head"><header><?= $isEdit ? 'แก้ไขข้อมูลการแข่งขัน' : 'เพิ่มข้อมูลการแข่งขัน' ?></header></div>
    <div class="card-body">
        <form method="post" action="<?= $isEdit ? site_url('adminz/tournaments/' . $item['Tournament_id']) : site_url('adminz/tournaments') ?>">
            <?= csrf_field() ?>
            <?php if ($isEdit): ?><input type="hidden" name="_method" value="PUT"><?php endif ?>
            <h5 class="ui-section">1. ข้อมูลหลัก</h5>
            <div class="row">
                <div class="col-md-6">
                    <label>ชื่อการแข่งขัน</label>
                    <select class="form-select" name="ref_tournament_name_id" required>
                        <option value="">เลือกชื่อการแข่งขัน</option>
                        <?php foreach ($ref_tournament_names as $r): ?>
                            <option value="<?= $r['tmn_id'] ?>" <?= (old('ref_tournament_name_id', $item['ref_tournament_name_id'] ?? '') == $r['tmn_id']) ? 'selected' : '' ?>><?= esc($r['tmn_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    
                    <label>ชื่อเกมที่แข่งขัน</label>
                    <select class="form-select" name="ref_game_id" id="gameSelectEl" required>
                        <option value="">เลือกเกม</option>
                        <?php foreach ($ref_games as $r): ?>
                            <option value="<?= $r['game_id'] ?>" data-active="<?= (int)$r['active_players'] ?>" data-sub="<?= (int)$r['substitute_players'] ?>" <?= (old('ref_game_id', $item['ref_game_id'] ?? '') == $r['game_id']) ? 'selected' : '' ?>><?= esc($r['game_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label>ประเภทการแข่งขัน</label>
                    <select class="form-select" name="competition_type">
                        <option value="team" <?= (($item['competition_type'] ?? 'team') === 'team') ? 'selected' : '' ?>>ทีม</option>
                        <option value="solo" <?= (($item['competition_type'] ?? '') === 'solo') ? 'selected' : '' ?>>เดี่ยว</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label>รุ่นการแข่งขัน</label>
                    <input class="form-control" name="division" value="<?= esc(old('division', $item['division'] ?? '')) ?>">
                </div>
                <div class="col-md-4">
                    <label>จำนวนทีมที่รับ</label>
                    <select class="form-select" name="max_teams">
                        <option value="">ไม่จำกัด</option>
                        <?php 
                        $options = ['4', '8', '16', '32', '64', '128'];
                        $current = old('max_teams', $item['max_teams'] ?? '');
                        foreach ($options as $opt): 
                        ?>
                            <option value="<?= $opt ?>" <?= $current == $opt ? 'selected' : '' ?>><?= $opt ?> ทีม</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label>ตัวจริง</label>
                    <div id="text-active" class="form-control bg-light"><?= esc($item['active_players'] ?? '-') ?> คน</div>
                </div>
                <div class="col-md-2">
                    <label>ตัวสำรอง</label>
                    <div id="text-substitute" class="form-control bg-light"><?= esc($item['substitute_players'] ?? '-') ?> คน</div>
                </div>
                <div class="col-md-3">
                    <label>ระดับการแข่งขัน</label>
                    <select class="form-select" name="ref_level_id" required>
                        <option value="">เลือกระดับ</option>
                        <?php foreach ($ref_levels as $r): ?>
                            <option value="<?= $r['level_id'] ?>" <?= (old('ref_level_id', $item['ref_level_id'] ?? '') == $r['level_id']) ? 'selected' : '' ?>><?= esc($r['level_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>สถานะ</label>
                    <select class="form-select" name="status" required>
                        <option value="">เลือกสถานะ</option>
                        <option value="draft" <?= (old('status', $item['status'] ?? '') == 'draft') ? 'selected' : '' ?>>ร่าง</option>
                        <option value="open" <?= (old('status', $item['status'] ?? '') == 'open') ? 'selected' : '' ?>>เปิดรับสมัคร</option>
                        <option value="closed" <?= (old('status', $item['status'] ?? '') == 'closed') ? 'selected' : '' ?>>ปิดรับสมัคร</option>
                    </select>
                </div>
            </div>
            <h5 class="ui-section">2. กติกาและรูปแบบ</h5>
            <div class="row">
                <div class="col-md-12">
                    <label>เกณฑ์การรับสมัคร</label>
                    <textarea class="form-control" name="application_criteria"><?= esc(old('application_criteria', $item['application_criteria'] ?? '')) ?></textarea>
                </div>
                <div class="col-md-6">
                    <label>กฎกติกา</label>
                    <textarea class="form-control" name="rules"><?= esc(old('rules', $item['rules'] ?? '')) ?></textarea>
                </div>
                <div class="col-md-6">
                    
                    <label>รูปแบบการแข่งขัน</label>
                    <select class="form-select" name="ref_format_id">
                        <option value="">เลือกรูปแบบ</option>
                        <?php foreach ($ref_formats as $r): ?>
                            <option value="<?= $r['formats_id'] ?>" <?= (old('ref_format_id', $item['ref_format_id'] ?? '') == $r['formats_id']) ? 'selected' : '' ?>><?= esc($r['formats_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-12">
                    <label>สถานที่การแข่งขัน</label>
                    <input class="form-control" name="venue" value="<?= esc(old('venue', $item['venue'] ?? '')) ?>">
                </div>
            </div>
            <h5 class="ui-section">3. กำหนดการ</h5>
            <p class="ui-hint">เว้นว่างได้ถ้ายังไม่กำหนด ระบบรับสมัครเฉพาะช่วงวันรับสมัคร</p>
            <div class="row">
                <div class="col-md-6"><label>วันเปิดรับสมัคร</label><input class="form-control" type="datetime-local" min="2000-01-01T00:00" max="2100-12-31T23:59" name="registration_open_at" value="<?= esc(str_replace(' ', 'T', $item['registration_open_at'] ?? '')) ?>"></div>
                <div class="col-md-6"><label>วันปิดรับสมัคร</label><input class="form-control" type="datetime-local" min="2000-01-01T00:00" max="2100-12-31T23:59" name="registration_close_at" value="<?= esc(str_replace(' ', 'T', $item['registration_close_at'] ?? '')) ?>"></div>
                <div class="col-md-6"><label>วันเริ่มแข่งขัน</label><input class="form-control" type="datetime-local" min="2000-01-01T00:00" max="2100-12-31T23:59" name="start_at" value="<?= esc(str_replace(' ', 'T', $item['start_at'] ?? '')) ?>"></div>
                <div class="col-md-6"><label>วันจบการแข่งขัน</label><input class="form-control" type="datetime-local" min="2000-01-01T00:00" max="2100-12-31T23:59" name="end_at" value="<?= esc(str_replace(' ', 'T', $item['end_at'] ?? '')) ?>"></div>
            </div>
            <button class="btn btn-primary"><i class="fa fa-save"></i> บันทึก</button>
            <a class="btn btn-default" href="<?= site_url('adminz/tournaments') ?>">กลับ</a>
        </form>
    </div>
</div>

<script>
function updatePlayersFromApi(gameId) {
    if (!gameId) {
        document.getElementById('text-active').innerHTML = '- คน';
        document.getElementById('text-substitute').innerHTML = '- คน';
        return;
    }
    var baseUrl = '<?= base_url() ?>';
    fetch(baseUrl + 'api/game-players/' + gameId, {credentials: 'same-origin'})
        .then(function(r) { return r.json(); })
        .then(function(data) {
            document.getElementById('text-active').innerHTML = data.active_players + ' คน';
            document.getElementById('text-substitute').innerHTML = data.substitute_players + ' คน';
        })
        .catch(function(e) { console.error('game fetch error', e); });
}

document.addEventListener('DOMContentLoaded', function() {
    var sel = document.getElementById('gameSelectEl');
    if (!sel) return;

    sel.addEventListener('change', function() {
        updatePlayersFromApi(this.value);
    });

    if (typeof jQuery !== 'undefined') {
        jQuery('#gameSelectEl').on('change select2:select', function() {
            updatePlayersFromApi(jQuery(this).val());
        });
    }

    if (sel.value) {
        updatePlayersFromApi(sel.value);
    }

    [['registration_open_at', 'registration_close_at'], ['start_at', 'end_at']].forEach(function (pair) {
        var from = document.querySelector('[name="' + pair[0] + '"]');
        var to = document.querySelector('[name="' + pair[1] + '"]');
        function check() {
            to.setCustomValidity(from.value && to.value && to.value < from.value ? 'ต้องไม่ก่อนวันเริ่มต้น' : '');
        }
        from.addEventListener('input', check);
        to.addEventListener('input', check);
        check();
    });
});
</script>

<?= $this->endSection() ?>