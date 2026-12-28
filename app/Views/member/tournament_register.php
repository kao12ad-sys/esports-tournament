<?= $this->extend('layouts/member') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="member-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <div class="member-label">สมัครแข่งขัน</div>
                    <h3><?= esc($tournament['name']) ?></h3>
                    <p class="text-muted mb-0"><?= esc($tournament['game_name']) ?> · <?= esc($tournament['competition_type'] === 'team' ? 'ทีม' : 'เดี่ยว') ?></p>
                </div>
                <a href="<?= site_url('member/tournaments') ?>" class="btn btn-outline-secondary btn-sm"><i class="fa fa-arrow-left"></i> กลับ</a>
            </div>

            <div class="alert alert-info">
                <?php 
                    $isSolo    = $tournament['competition_type'] === 'solo';
                    $activeCnt = $isSolo ? 1 : max(1, (int)($tournament['active_players'] ?? 1));
                    $subCount  = $isSolo ? 0 : max(0, (int)($tournament['substitute_players'] ?? 0));
                ?>
                <strong>เงื่อนไขการสมัคร:</strong><br>
                - ตัวจริง (Active Players): ต้องเลือกให้ครบ <?= esc($activeCnt) ?> คน<br>
                - ตัวสำรอง (Substitute): เลือกได้ไม่เกิน <?= esc($subCount) ?> คน<br>
                - โค้ช (Coach): สามารถเลือกได้ไม่เกิน 1 คน (ถ้ามี)
            </div>

            <form method="post" action="<?= site_url('member/tournaments/register/' . $tournament['Tournament_id']) ?>">
                <?= csrf_field() ?>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold mb-3">ตัวจริง (<?= esc($activeCnt) ?> คน) <span class="text-danger">*</span></label>
                        <?php $minPlayers = $activeCnt; ?>
                        <?php for ($i = 1; $i <= $minPlayers; $i++): ?>
                            <div class="mb-3">
                                <label class="form-label" style="font-size: 13px;">ผู้เล่นคนที่ <?= $i ?></label>
                                <select class="form-select" name="active_ids[]" required>
                                    <option value="">-- เลือกผู้เล่น --</option>
                                    <?php foreach (($teamAthletes ?? []) as $athlete): ?>
                                        <option value="<?= $athlete['id'] ?>"><?= esc($athlete['username']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endfor; ?>
                    </div>

                    <?php $substituteCount = $subCount; ?>
                    <?php if ($substituteCount > 0): ?>
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold mb-3">ตัวสำรอง (สูงสุด <?= esc($substituteCount) ?> คน)</label>
                        <?php for ($i = 1; $i <= $substituteCount; $i++): ?>
                            <div class="mb-3">
                                <label class="form-label" style="font-size: 13px;">สำรองคนที่ <?= $i ?></label>
                                <select class="form-select" name="substitute_ids[]">
                                    <option value="">-- ไม่ระบุ --</option>
                                    <?php foreach (($teamAthletes ?? []) as $athlete): ?>
                                        <option value="<?= $athlete['id'] ?>"><?= esc($athlete['username']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endfor; ?>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">โค้ช / ผู้จัดการทีม (ถ้ามี)</label>
                    <select class="form-select" name="coach_ids[]">
                        <option value="">-- ไม่ระบุ --</option>
                        <?php foreach (($teamCoaches ?? []) as $coach): ?>
                            <option value="<?= $coach['id'] ?>"><?= esc($coach['username']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">หมายเหตุ (ถ้ามี)</label>
                    <textarea class="form-control" name="note" rows="3" placeholder="ระบุหมายเหตุเพิ่มเติมถึงผู้จัด..."></textarea>
                </div>
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg"><i class="fa fa-paper-plane"></i> ยืนยันการสมัครแข่งขัน</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const selects = document.querySelectorAll('select[name="active_ids[]"], select[name="substitute_ids[]"], select[name="coach_ids[]"]');
    
    function updateOptions() {
        let selectedValues = [];
        selects.forEach(s => {
            if (s.value) selectedValues.push(s.value);
        });

        selects.forEach(s => {
            const currentValue = s.value;
            Array.from(s.options).forEach(opt => {
                if (opt.value === "") return;
                
                if (selectedValues.includes(opt.value) && opt.value !== currentValue) {
                    opt.disabled = true;
                } else {
                    opt.disabled = false;
                }
            });
        });
    }

    selects.forEach(s => s.addEventListener('change', updateOptions));
    updateOptions(); // Run on load
});
</script>
<?= $this->endSection() ?>

<?= $this->endSection() ?>
